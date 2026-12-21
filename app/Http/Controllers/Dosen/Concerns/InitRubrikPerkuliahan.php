<?php

namespace App\Http\Controllers\Dosen\Concerns;

use App\Models\NilaiEwmp;
use App\Models\Periode;
use App\Services\Siakad\SiakadClient;
use App\Services\Siakad\SiakadException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Shared init + operasi SIAKAD untuk R01/R02 rubrik perkuliahan.
 *
 * Load periode aktif + nilai EWMP di constructor controller.
 * Null-safe: kalau tidak ada periode aktif, abort 503 dengan pesan jelas.
 */
trait InitRubrikPerkuliahan
{
    protected ?Periode $periode = null;
    protected ?NilaiEwmp $nilai_ewmp = null;
    protected string $periodeAktif = '';

    protected function initRubrikContext(string $namaTabelRubrik): void
    {
        $this->periode = Periode::where('is_active', 1)->first();

        if (!$this->periode) {
            abort(503, 'Tidak ada periode penilaian aktif. Hubungi administrator.');
        }

        $this->periodeAktif = $this->periode->tahun_ajaran . $this->periode->semester;

        $this->nilai_ewmp = NilaiEwmp::where('nama_tabel_rubrik', $namaTabelRubrik)->first();

        if (!$this->nilai_ewmp) {
            abort(503, "Nilai EWMP untuk {$namaTabelRubrik} belum diset. Hubungi administrator.");
        }
    }

    /**
     * Hitung point rubrik perkuliahan.
     * Formula: (tatap_muka / 16) * (jumlah_peserta / 40) * ewmp * sks
     */
    protected function hitungPointPerkuliahan(int $tatapMuka, int $jmlPeserta, float $sks): float
    {
        return ($tatapMuka / 16) * ($jmlPeserta / 40) * $this->nilai_ewmp->ewmp * $sks;
    }

    /**
     * Shared implementation: AJAX GET /siakad untuk tampilkan modal pilih kelas.
     *
     * @param  class-string  $modelClass Model R01PerkuliahanTeori atau R02PerkuliahanPraktikum
     * @param  string        $sksField   'teori' atau 'praktikum'
     * @param  string        $rubricTag  'R01' atau 'R02' untuk log context
     */
    protected function siakadFetchKelas(
        Request $request,
        SiakadClient $siakad,
        string $modelClass,
        string $sksField,
        string $rubricTag,
    ): array {
        $request->validate([
            'kodeProdi' => 'required|string|min:2|max:20',
        ]);

        $kodeJenjang = substr((string) $request->kodeProdi, 0, 1);
        $kodeProdi   = substr((string) $request->kodeProdi, 1);
        $nipDosen    = Auth::user()?->pegawai_nip;

        try {
            $kelasList = $siakad->getKelasPerkuliahan(
                thsms:  $this->periodeAktif,
                kdjen:  $kodeJenjang,
                kdpst:  $kodeProdi,
                nodos:  (string) $nipDosen,
                sksMk:  $sksField === 'praktikum' ? 'praktikum' : '',
                limit:  30,
            );
        } catch (SiakadException $e) {
            Log::warning("{$rubricTag} siakad fetch kelas gagal", ['error' => $e->getMessage()]);
            return [
                'res'         => '<tr><td colspan="8" class="text-danger text-center">Gagal ambil data dari SIAKAD: ' . e($e->getMessage()) . '</td></tr>',
                'kodeProdi'   => $kodeProdi,
                'kodeJenjang' => $kodeJenjang,
            ];
        }

        // Prefetch kelas yg sudah tersimpan (hindari N+1 di partial).
        $idKlsList = array_column($kelasList, 'id_kls');
        $existing  = $modelClass::where('periode_id', $this->periode->id)
            ->where('nip', $nipDosen)
            ->whereIn('kode_kelas', $idKlsList)
            ->pluck('kode_kelas')
            ->flip();

        return [
            'res' => view('backend.dosen.rubriks._siakad_kelas_rows', [
                'kelasList' => $kelasList,
                'existing'  => $existing,
                'sksField'  => $sksField,
            ])->render(),
            'kodeProdi'   => $kodeProdi,
            'kodeJenjang' => $kodeJenjang,
        ];
    }

    /**
     * Shared implementation: POST /siakad_post untuk simpan kelas yg dipilih.
     */
    protected function siakadStorePerkuliahan(
        Request $request,
        SiakadClient $siakad,
        string $modelClass,
        string $sksField,
        string $rubricTag,
        string $redirectPath,
    ): \Illuminate\Http\JsonResponse {
        $validated = $request->validate([
            'kodeJenjang' => 'required|string|size:1',
            'kodeProdi'   => 'required|string|min:1|max:10',
            'id_kelas'    => 'required|array|min:1',
            'id_kelas.*'  => 'required|string|max:100',
            'keterangan'  => 'nullable|string|max:500',
        ]);

        $nipDosen    = Auth::user()?->pegawai_nip;
        $kodeJenjang = $validated['kodeJenjang'];
        $kodeProdi   = $validated['kodeProdi'];
        $sksMkParam  = $sksField === 'praktikum' ? 'praktikum' : '';

        $perkuliahan = [];
        $errors      = [];

        foreach ($validated['id_kelas'] as $idKelas) {
            try {
                $kelasResp = $siakad->getKelasPerkuliahan(
                    thsms:  $this->periodeAktif,
                    kdjen:  $kodeJenjang,
                    kdpst:  $kodeProdi,
                    idKls:  $idKelas,
                    sksMk:  $sksMkParam,
                    limit:  5,
                );
                $kelas = $kelasResp[0] ?? null;
                if (!$kelas) {
                    $errors[] = "Kelas {$idKelas} tidak ditemukan di SIAKAD";
                    continue;
                }

                $absensiResp = $siakad->getAbsensi(
                    thsms:  $this->periodeAktif,
                    kdjen:  $kodeJenjang,
                    kdpst:  $kodeProdi,
                    idKls:  $idKelas,
                    nodos:  (string) $nipDosen,
                    date1:  $this->periode->tanggal_awal,
                    date2:  $this->periode->tanggal_akhir,
                );
                $presensi = $absensiResp[0]['detail'] ?? [];
            } catch (SiakadException $e) {
                Log::warning("{$rubricTag} siakad fetch gagal", ['id_kls' => $idKelas, 'error' => $e->getMessage()]);
                $errors[] = "Kelas {$idKelas}: {$e->getMessage()}";
                continue;
            }

            $jumlahSks  = (float) ($kelas['sks_mk_info'][$sksField] ?? 0);
            $jumlahTM   = count($presensi);
            $jmlPeserta = (int) ($kelas['jml_peserta'] ?? 0);
            $point      = $this->hitungPointPerkuliahan($jumlahTM, $jmlPeserta, $jumlahSks);

            $perkuliahan[] = [
                'periode_id'        => $this->periode->id,
                'nip'               => $nipDosen,
                'nama_matkul'       => $kelas['nama_mk'],
                'kode_kelas'        => $kelas['id_kls'],
                'jumlah_sks'        => $jumlahSks,
                'jumlah_mahasiswa'  => $jmlPeserta,
                'jumlah_tatap_muka' => $jumlahTM,
                'id_prodi'          => $kodeJenjang . $kodeProdi,
                'is_bkd'            => 0,
                'is_verified'       => 0,
                'sumber_data'       => 'siakad',
                'point'             => $point,
                'created_at'        => now(),
                'updated_at'        => now(),
                'keterangan'        => $validated['keterangan'] ?? null,
            ];
        }

        if (empty($perkuliahan)) {
            return response()->json([
                'text' => 'Gagal: tidak ada data valid. ' . implode(' | ', $errors),
            ], 422);
        }

        DB::transaction(fn () => $modelClass::insert($perkuliahan));

        $msg = 'Yeay, Data Pengajaran Berhasil Disimpan (' . count($perkuliahan) . ' kelas)';
        if (!empty($errors)) {
            $msg .= '. Beberapa gagal: ' . implode(' | ', $errors);
        }

        return response()->json([
            'text' => $msg,
            'url'  => url($redirectPath),
        ]);
    }
}
