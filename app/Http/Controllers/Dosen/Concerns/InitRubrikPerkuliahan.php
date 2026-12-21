<?php

namespace App\Http\Controllers\Dosen\Concerns;

use App\Models\NilaiEwmp;
use App\Models\Periode;

/**
 * Shared init untuk R01/R02 rubrik perkuliahan.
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
}
