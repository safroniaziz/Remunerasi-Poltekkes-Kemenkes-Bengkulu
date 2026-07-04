<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pesan;
use App\Models\Pegawai;
use App\Models\Periode;
use App\Models\JabatanDs;
use App\Models\JabatanDt;
use App\Models\NilaiEwmp;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Activitylog\Traits\LogsActivity;


class DashboardController extends Controller
{
    public function dashboard(){
        $periodeAktif = Periode::where('is_active',1)->first();
        $jumlahDosen = Pegawai::where('is_active',1)->count();
        $jumlahDosenNonaktif = Pegawai::where('is_active',0)->count();
        $jumlahRubrik = NilaiEwmp::count();
        $jumlahJurusan = Pegawai::distinct('jurusan')->count('jurusan');
        $jumlahJabatanDt = JabatanDt::count();
        $jumlahJabatanDs = JabatanDs::count();
        $jumlahPesanBelumDibaca = Pesan::where('is_read',0)->count();
        $jumlahVerifikator = User::whereHas('roles', function ($query) {
            $query->where('name', 'verifikator');
        })->count();
        $jumlahUserRole =   3;

        // Distribusi dosen aktif per jurusan (untuk radar & bar chart).
        $dosenPerJurusan = Pegawai::where('is_active', 1)
            ->selectRaw('COALESCE(NULLIF(jurusan, ""), "Tidak Diketahui") as jurusan, COUNT(*) as total')
            ->groupBy('jurusan')
            ->orderByDesc('total')
            ->get();
        $jurusanLabels = $dosenPerJurusan->pluck('jurusan')->map(function ($j) {
            return $j;
        })->values();
        $jurusanData = $dosenPerJurusan->pluck('total')->values();

        // Komposisi dosen berdasarkan jenis kelamin (untuk donut chart).
        $dosenPerGender = Pegawai::where('is_active', 1)
            ->selectRaw('COALESCE(NULLIF(jenis_kelamin, ""), "Tidak Diketahui") as jenis_kelamin, COUNT(*) as total')
            ->groupBy('jenis_kelamin')
            ->get();
        $genderLabels = $dosenPerGender->pluck('jenis_kelamin')->map(function ($g) {
            $key = strtoupper(trim((string) $g));
            if (in_array($key, ['L', 'LAKI-LAKI', 'LAKI LAKI', 'PRIA', 'M'])) return 'Laki-laki';
            if (in_array($key, ['P', 'PEREMPUAN', 'WANITA', 'F'])) return 'Perempuan';
            return $g;
        })->values();
        $genderData = $dosenPerGender->pluck('total')->values();

        // Ringkasan entitas master (untuk column chart).
        $masterSummary = [
            'labels' => ['Dosen Aktif', 'Rubrik', 'Jurusan', 'Jabatan DT', 'Jabatan DS', 'Verifikator'],
            'data'   => [$jumlahDosen, $jumlahRubrik, $jumlahJurusan, $jumlahJabatanDt, $jumlahJabatanDs, $jumlahVerifikator],
        ];

        activity()
        ->causedBy(auth()->user()->id)
        ->event('accessed')
        ->log(auth()->user()->nama_user . ' has accessed the Dashboard value page.');
        return view('backend.dashboard',[
            'periodeAktif'              => $periodeAktif,
            'jumlahRubrik'              => $jumlahRubrik,
            'jumlahDosen'               => $jumlahDosen,
            'jumlahDosenNonaktif'       => $jumlahDosenNonaktif,
            'jumlahJurusan'             => $jumlahJurusan,
            'jumlahJabatanDt'           => $jumlahJabatanDt,
            'jumlahJabatanDs'           => $jumlahJabatanDs,
            'jumlahPesanBelumDibaca'    => $jumlahPesanBelumDibaca,
            'jumlahVerifikator'         => $jumlahVerifikator,
            'jumlahUserRole'            => $jumlahUserRole,
            'jurusanLabels'            => $jurusanLabels,
            'jurusanData'              => $jurusanData,
            'genderLabels'             => $genderLabels,
            'genderData'               => $genderData,
            'masterSummary'            => $masterSummary,
        ]);
    }
}
