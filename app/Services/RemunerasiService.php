<?php

namespace App\Services;

/**
 * Pusat perhitungan remunerasi nominatif.
 *
 * Rumus:
 *   total_remunerasi = PIR x Job Value   (dari jabatan grade tertinggi)
 *   total_insentif   = 70% x total_remunerasi
 *   gaji_blu         = 30% x total_remunerasi
 *   harga_per_poin   = (total_insentif x 6) / total_point
 *   remun_bruto      = gaji_blu + total_insentif
 *   remun_diterima   = remun_bruto - (pajak% x remun_bruto)
 *
 * Rumus ini dipakai bersama oleh view laporan, export Excel, halaman cetak,
 * dan perhitungan kartu ringkasan agar konsisten di satu tempat.
 */
class RemunerasiService
{
    const PERSEN_INSENTIF   = 0.70;
    const PERSEN_GAJI_BLU   = 0.30;
    const FAKTOR_HARGA_POIN = 6;
    const POIN_STANDAR      = 40;

    /**
     * Hitung Gaji BLU & Harga Point pada level jabatan (per grade) dari PIR & Job Value.
     * Dipakai saat menyimpan PIR agar kolom gaji_blu & harga_point ikut terupdate.
     *
     *   total_remunerasi = PIR x Job Value
     *   total_insentif   = 70% x total_remunerasi
     *   harga_per_poin   = (total_insentif x 6) / 40
     *   gaji_blu         = 30% x total_remunerasi
     */
    public static function hitungJabatan($pir, $jobValue): array
    {
        $totalRemun    = (float) $pir * (float) $jobValue;
        $totalInsentif = self::PERSEN_INSENTIF * $totalRemun;
        $hargaPerPoin  = self::POIN_STANDAR > 0 ? ($totalInsentif * self::FAKTOR_HARGA_POIN) / self::POIN_STANDAR : 0;
        $gajiBlu       = self::PERSEN_GAJI_BLU * $totalRemun;

        return [
            'total_remun'    => $totalRemun,
            'total_insentif' => $totalInsentif,
            'harga_per_poin' => $hargaPerPoin,
            'gaji_blu'       => $gajiBlu,
        ];
    }

    public static function resolveJabatan($dosen): array
    {
        $jf  = $dosen->nama_jabatan_fungsional_aktif;
        $jdt = $dosen->nama_jabatan_dt_aktif;

        $data = [
            'jabatan_fungsional' => $jf ?: '-',
            'jabatan_dt'         => $jdt ?: '-',
            'grade'              => '-',
            'pir'                => 0.0,
            'job_value'          => 0.0,
        ];

        if ($jf && $jdt) {
            if ($dosen->grade_jabatan_fungsional_aktif >= $dosen->grade_jabatan_dt_aktif) {
                $data['grade']     = $dosen->grade_jabatan_fungsional_aktif;
                $data['pir']       = (float) $dosen->pir_jabatan_fungsional_aktif;
                $data['job_value'] = (float) $dosen->job_value_jabatan_fungsional_aktif;
            } else {
                $data['grade']     = $dosen->grade_jabatan_dt_aktif;
                $data['pir']       = (float) $dosen->pir_jabatan_dt_aktif;
                $data['job_value'] = (float) $dosen->job_value_jabatan_dt_aktif;
            }
        } elseif (! $jf && $jdt) {
            $data['grade']     = $dosen->grade_jabatan_dt_aktif;
            $data['pir']       = (float) $dosen->pir_jabatan_dt_aktif;
            $data['job_value'] = (float) $dosen->job_value_jabatan_dt_aktif;
        } elseif ($jf && ! $jdt) {
            $data['grade']     = $dosen->grade_jabatan_fungsional_aktif;
            $data['pir']       = (float) $dosen->pir_jabatan_fungsional_aktif;
            $data['job_value'] = (float) $dosen->job_value_jabatan_fungsional_aktif;
        }

        return $data;
    }

    public static function pajakPersen($golongan): int
    {
        if (in_array($golongan, ['IIIA', 'IIIB', 'IIIC', 'IIID'])) {
            return 5;
        }

        if (in_array($golongan, ['IVA', 'IVB', 'IVC', 'IVD'])) {
            return 15;
        }

        return 100;
    }

    /**
     * Hitung seluruh komponen remunerasi untuk satu dosen.
     */
    public static function hitung($dosen, $totalPoint = null): array
    {
        $totalPoint = (float) ($totalPoint ?? $dosen->total_point);
        $jabatan    = self::resolveJabatan($dosen);
        $golongan   = $dosen->nama_pangkat_golongan_aktif ?: '-';
        $pajak      = self::pajakPersen($golongan);

        // Komponen per-grade (gaji_blu & harga per poin dari PIR x Job Value).
        $j             = self::hitungJabatan($jabatan['pir'], $jabatan['job_value']);
        $totalRemun    = $j['total_remun'];
        $totalInsentif = $j['total_insentif'];
        $gajiBlu       = $j['gaji_blu'];
        $hargaPerPoin  = $j['harga_per_poin'];

        // Remun mengikuti poin dosen: gaji_blu + (total_point x harga_per_poin).
        $remunBruto         = $gajiBlu + ($totalPoint * $hargaPerPoin);
        $potonganPajak      = ($pajak / 100) * $remunBruto;
        $remunDiterima      = $remunBruto - $potonganPajak;
        $remunDiterimaBulan = $remunDiterima / 6;

        return array_merge($jabatan, [
            'golongan'             => $golongan,
            'total_point'          => $totalPoint,
            'total_remun'          => $totalRemun,
            'total_insentif'       => $totalInsentif,
            'gaji_blu'             => $gajiBlu,
            'harga_per_poin'       => $hargaPerPoin,
            'pajak_persen'         => $pajak,
            'potongan_pajak'       => $potonganPajak,
            'remun_bruto'          => $remunBruto,
            'remun_diterima'       => $remunDiterima,
            'remun_diterima_bulan' => $remunDiterimaBulan,
        ]);
    }
}
