<?php

namespace App\Http\Controllers\Dosen;

use App\Models\Prodi;
use App\Models\Pegawai;
use App\Models\Periode;
use App\Models\NilaiEwmp;
use App\Services\Siakad\SiakadClient;
use App\Services\Siakad\SiakadException;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\R02PerkuliahanPraktikum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Traits\LogsActivity;


class R02DosenPerkuliahanPraktikumController extends Controller
{
    private $nilai_ewmp;
    private $periode;
    private $periodeAktif;
    public function __construct()
    {
        $this->periode = Periode::where('is_active',1)->first();
        $this->periodeAktif = $this->periode->tahun_ajaran.''.$this->periode->semester;
        $this->nilai_ewmp = NilaiEwmp::where('nama_tabel_rubrik','r02_perkuliahan_praktikums')->first();
    }

    public function index(){
        $dataProdis = Prodi::all();
        $pegawais = Pegawai::all();
         $r02perkuliahanpraktikum = R02PerkuliahanPraktikum::where('nip',Auth::user()?->pegawai_nip)
                                                    ->where('periode_id',$this->periode->id)
                                                    ->orderBy('created_at','desc')->get();

                return view('backend/dosen/rubriks/r_02_perkuliahan_praktikums.index',[
                    'pegawais'                =>  $pegawais,
                    'periode'                 =>  $this->periode,
                    'dataProdis'                 =>  $dataProdis,
                    'r02perkuliahanpraktikums'    =>  $r02perkuliahanpraktikum,
                ]);
        }

    public function store(Request $request){
        $rules = [
            'kode_kelas'            =>  'required',
            'nama_matkul'            =>  'required',
            'jumlah_sks'            =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_mahasiswa'      =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_tatap_muka'     =>  'required|regex:/^[0-9]+$/|min:0',
            'is_bkd'                =>  'required',
            'id_prodi'                =>  'required',
        ];
        $text = [
            'jumlah_sks.required'       => 'Jumlah SKS harus diisi',
            'jumlah_sks.numeric'        => 'jumlah SKS harus berupa angka',
            'jumlah_mahasiswa.required' => 'Jumlah Mahasiswa harus diisi',
            'jumlah_mahasiswa.numeric'  => 'Jumlah Mahasiswa harus berupa angka',
            'jumlah_tatap_muka.required'=> 'Jumlah Tatap Muka harus diisi',
            'jumlah_tatap_muka.numeric' => 'Jumlah Tatap Muka harus berupa angka',
            'is_bkd.required'           => 'Status rubrik harus dipilih',
            'kode_kelas.required'           => 'Kode Kelas harus diisi',
            'nama_matkul.required'           => 'Nama Mata Kuliah harus dipilih',
            'id_prodi.required'           => 'Prodi mengajar harus dipilih',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $point = (($request->jumlah_tatap_muka/16)*($request->jumlah_mahasiswa/40))* $this->nilai_ewmp->ewmp*$request->jumlah_sks;
        $simpan = R02PerkuliahanPraktikum::create([
            'periode_id'        =>  $this->periode->id,
            // 'nip'               =>  Auth::user()?->pegawai_nip,
            'nip'=>Auth::user()?->pegawai_nip,	// optional by dosen
            'kode_kelas'       =>  $request->kode_kelas,
            'nama_matkul'       =>  $request->nama_matkul,
            'jumlah_sks'        =>  $request->jumlah_sks,
            'jumlah_tatap_muka' =>  $request->jumlah_tatap_muka,
            'jumlah_mahasiswa'  =>  $request->jumlah_mahasiswa,
            'id_prodi'  =>  $request->id_prodi,
            'is_bkd'            =>  $request->is_bkd,
            'is_verified'       =>  0,
            'point'             =>  $point,
            'keterangan'        =>  $request->keterangan,

        ]);

        $dosen = Pegawai::where('nip',Auth::user()?->pegawai_nip)->first();

        if (!empty($dosen)) {
            activity()
            ->causedBy($dosen)
            ->performedOn($simpan)
            ->event('dosen_created')
            ->withProperties([
                'created_fields' => $simpan, // Contoh informasi tambahan
            ])
            ->log(Auth::user()?->nama_user . ' has created a new R2 Perkuliahan Praktikum.');

            if ($simpan) {
                return response()->json([
                    'text'  =>  'Yeay, Rubrik Perkuliahan Praktikum baru berhasil ditambahkan',
                    'url'   =>  url('/dosen/r_02_perkuliahan_praktikum/'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, Rubrik Perkuliahan Praktikum gagal disimpan']);
            }
        }
        else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
    public function edit($r02perkuliahanpraktikum){
        $data = R02PerkuliahanPraktikum::where('id',$r02perkuliahanpraktikum)->first();
        return $data;
    }

    public function update(Request $request, R02PerkuliahanPraktikum $r02perkuliahanpraktikum){
        $rules = [
            'kode_kelas'            =>  'required',
            'nama_matkul'           =>  'required',
            'jumlah_sks'            =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_tatap_muka'     =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_mahasiswa'      =>  'required|regex:/^[0-9]+$/|min:0',
            'is_bkd'                =>  'required',
            'id_prodi'                =>  'required',
        ];
        $text = [
            'jumlah_sks.required'       => 'Jumlah SKS harus diisi',
            'jumlah_sks.numeric'        => 'jumlah SKS harus berupa angka',
            'jumlah_mahasiswa.required' => 'Jumlah Mahasiswa harus diisi',
            'jumlah_mahasiswa.numeric'  => 'Jumlah Mahasiswa harus berupa angka',
            'jumlah_tatap_muka.required'=> 'Jumlah Tatap Muka harus diisi',
            'jumlah_tatap_muka.numeric' => 'Jumlah Tatap Muka harus berupa angka',
            'is_bkd.required'           => 'Status rubrik harus dipilih',
            'kode_kelas.required'           => 'Kode Kelas harus diisi',
            'nama_matkul.required'           => 'Nama Mata Kuliah harus dipilih',
            'id_prodi.required'           => 'Prodi mengajar harus dipilih',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $point = (($request->jumlah_tatap_muka/16)*($request->jumlah_mahasiswa/40))* $this->nilai_ewmp->ewmp*$request->jumlah_sks;

        $data =  R02PerkuliahanPraktikum::where('id',$request->r02perkuliahanpraktikum_id_edit)->first();
        $oldData = $data->toArray();

        $update = $data->update([
            'periode_id'        =>  $this->periode->id,
            // 'nip'               =>  Auth::user()?->pegawai_nip,
            'nip'=>Auth::user()?->pegawai_nip,	// optional by dosen
            'kode_kelas'       =>  $request->kode_kelas,
            'nama_matkul'       =>  $request->nama_matkul,
            'jumlah_sks'        =>  $request->jumlah_sks,
            'jumlah_tatap_muka' =>  $request->jumlah_tatap_muka,
            'jumlah_mahasiswa'  =>  $request->jumlah_mahasiswa,
            'id_prodi'  =>  $request->id_prodi,
            'is_bkd'            =>  $request->is_bkd,
            'is_verified'       =>  0,
            'point'             =>  $point,
            'keterangan'        =>  $request->keterangan,
        ]);

        $newData = $data->toArray();

        $dosen = Pegawai::where('nip',Auth::user()?->pegawai_nip)->first();
        if (!empty($dosen)) {
        activity()
            ->causedBy($dosen)
            ->performedOn($data)
            ->event('dosen_updated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(Auth::user()?->nama_user . ' has updated the R2 Perkuliahan Praktikum data.');

            if ($update) {
                return response()->json([
                    'text'  =>  'Yeay, Rubrik Perkuliahan Praktikum berhasil diubah',
                    'url'   =>  url('/dosen/r_02_perkuliahan_praktikum/'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, Rubrik Perkuliahan Praktikum anda gagal diubah']);
            }
        }else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
    public function delete($r02perkuliahanpraktikum){
        $data =  R02PerkuliahanPraktikum::where('id',$r02perkuliahanpraktikum)->first();
        $oldData = $data->toArray();
        $delete = R02PerkuliahanPraktikum::where('id',$r02perkuliahanpraktikum)->delete();

        $dosen = Pegawai::where('nip',Auth::user()?->pegawai_nip)->first();

        if (!empty($dosen)) {
            activity()
            ->causedBy($dosen)
            ->performedOn($data)
            ->event('dosen_deleted')
            ->withProperties([
                'old_data' => $oldData, // Data lama
            ])
            ->log(Auth::user()?->nama_user . ' has deleted the R01 Perkuliahan Teori data.');

            if ($delete) {
                return response()->json([
                    'text'  =>  'Yeay, Rubrik Perkuliahan Praktikum berhasil dihapus',
                    'url'   =>  route('dosen.r_02_perkuliahan_praktikum'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, Rubrik Perkuliahan Praktikum gagal dihapus']);
            }
        }else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
    public function verifikasi(R02PerkuliahanPraktikum $r02perkuliahanpraktikum){
        $r02perkuliahanpraktikum->update([
            'is_verified'   =>  1,
        ]);

        $notification = array(
            'message' => 'Berhasil, status verifikasi berhasil diubah',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function tolak(R02PerkuliahanPraktikum $r02perkuliahanpraktikum){
        $r02perkuliahanpraktikum->update([
            'is_verified'   =>  0,
        ]);

        $notification = array(
            'message' => 'Berhasil, status verifikasi berhasil diubah',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function siakad(Request $request, SiakadClient $siakad){
        $kodeJenjang = substr((string) $request->kodeProdi, 0, 1);
        $kodeProdi   = substr((string) $request->kodeProdi, 1);
        $nipDosen    = Auth::user()?->pegawai_nip;

        try {
            $kelasList = $siakad->getKelasPerkuliahan(
                thsms:  $this->periodeAktif,
                kdjen:  $kodeJenjang,
                kdpst:  $kodeProdi,
                nodos:  (string) $nipDosen,
                sksMk:  'praktikum',
                limit:  30,
            );
        } catch (SiakadException $e) {
            Log::warning('R02 siakad fetch kelas gagal', ['error' => $e->getMessage()]);
            return [
                'res'         => '<tr><td colspan="8" class="text-danger text-center">Gagal ambil data dari SIAKAD: ' . e($e->getMessage()) . '</td></tr>',
                'kodeProdi'   => $kodeProdi,
                'kodeJenjang' => $kodeJenjang,
            ];
        }

        $res = '';
        $no  = 1;
        if (!empty($kelasList)) {
            // Prefetch semua kelas yg sudah tersimpan untuk dosen+periode ini
            // dalam satu query, hindari N+1.
            $idKlsList = array_column($kelasList, 'id_kls');
            $existing  = R02PerkuliahanPraktikum::where('periode_id', $this->periode->id)
                ->where('nip', $nipDosen)
                ->whereIn('kode_kelas', $idKlsList)
                ->pluck('kode_kelas')
                ->flip();

            foreach ($kelasList as $value) {
                $alreadySaved = isset($existing[$value['id_kls']]);
                $statusDisabled = $alreadySaved ? 'disabled' : '';
                $class          = $alreadySaved ? 'class="bg-success"' : '';

                $res .=
                '<tr ' . $class . '>
                    <td><input type="checkbox" name="id_kelas[]" value="' . e($value['id_kls']) . '" ' . $statusDisabled . '></td>
                    <td>' . $no++ . '</td>
                    <td>' . e($value['nama_mk']) . '</td>
                    <td>' . e($value['jml_peserta']) . '</td>
                    <td>' . e($value['kdpst']) . '</td>
                    <td>' . e($value['kdjen']) . '</td>
                    <td>' . e($value['semester']) . '</td>
                    <td>' . e($value['sks_mk_info']['praktikum'] ?? '-') . '</td>
                </tr>';
            }
        } else {
            $res = '<tr><td colspan="8" class="text-danger text-center">Data Kosong</td></tr>';
        }

        return [
            'res'         => $res,
            'kodeProdi'   => $kodeProdi,
            'kodeJenjang' => $kodeJenjang,
        ];
    }

    public function siakadPost(Request $request, SiakadClient $siakad){
        $nipDosen    = Auth::user()?->pegawai_nip;
        $kodeJenjang = $request->kodeJenjang;
        $kodeProdi   = $request->kodeProdi;

        if (empty($request->id_kelas) || !is_array($request->id_kelas)) {
            return response()->json(['text' => 'Pilih minimal satu kelas'], 422);
        }

        $perkuliahan = [];
        $errors      = [];

        foreach ($request->id_kelas as $idKelas) {
            try {
                $kelasResp = $siakad->getKelasPerkuliahan(
                    thsms:  $this->periodeAktif,
                    kdjen:  $kodeJenjang,
                    kdpst:  $kodeProdi,
                    idKls:  $idKelas,
                    sksMk:  'praktikum',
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
                Log::warning('R02 siakad fetch gagal', ['id_kls' => $idKelas, 'error' => $e->getMessage()]);
                $errors[] = "Kelas {$idKelas}: {$e->getMessage()}";
                continue;
            }

            $jumlahSks  = $kelas['sks_mk_info']['praktikum'] ?? 0;
            $jumlahTM   = count($presensi);
            $jmlPeserta = $kelas['jml_peserta'] ?? 0;
            $point      = (($jumlahTM / 16) * ($jmlPeserta / 40)) * $this->nilai_ewmp->ewmp * $jumlahSks;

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
                'keterangan'        => $request->keterangan,
            ];
        }

        if (empty($perkuliahan)) {
            return response()->json([
                'text' => 'Gagal: tidak ada data valid. ' . implode(' | ', $errors),
            ], 422);
        }

        DB::transaction(fn () => R02PerkuliahanPraktikum::insert($perkuliahan));

        $msg = 'Yeay, Data Pengajaran Praktikum Siakad Berhasil Disimpan (' . count($perkuliahan) . ' kelas)';
        if (!empty($errors)) {
            $msg .= '. Beberapa gagal: ' . implode(' | ', $errors);
        }

        return response()->json([
            'text' => $msg,
            'url'  => url('/dosen/r_02_perkuliahan_praktikum/'),
        ]);
    }
}
