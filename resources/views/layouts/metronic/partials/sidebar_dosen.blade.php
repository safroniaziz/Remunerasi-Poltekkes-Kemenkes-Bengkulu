{{-- Dashboard Dosen --}}
<div class="menu-item">
    <a class="menu-link {{ set_active('dosen.dashboard') }}" href="{{ route_metronic('dosen.dashboard') }}">
        <span class="menu-icon"><i class="ki-duotone ki-home fs-2"></i></span>
        <span class="menu-title">Dashboard</span>
    </a>
</div>

<div class="menu-item pt-5">
    <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Manajemen Rubrik Remunerasi</span></div>
</div>

{{-- Pendidikan Reguler --}}
@php
    $activeReguler = set_active([
        'dosen.r_01_perkuliahan_teori','dosen.r_02_perkuliahan_praktikum','dosen.r_03_membimbing_pencapaian_kompetensi',
        'dosen.r_04_membimbing_pendampingan_ukom','dosen.r_05_membimbing_praktik_pkk_pbl_klinik','dosen.r_06_menguji_ujian_osca',
        'dosen.r_07_membimbing_skripsi_lta_la_profesi','dosen.r_08_menguji_seminar_proposal_kti_lta_skripsi',
        'dosen.r_09_menguji_seminar_hasil_kti_lta_skripsi','dosen.r_010_menulis_buku_ajar_berisbn',
        'dosen.r_011_mengembangkan_modul_berisbn','dosen.r_012_membimbing_pkm'
    ]);
    $isOpenReguler = ($activeReguler == 'active' || $activeReguler == 'menu-open') ? 'hover show' : '';
@endphp
<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ $isOpenReguler }}">
    <span class="menu-link">
        <span class="menu-icon"><i class="ki-duotone ki-book-open fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
        <span class="menu-title">Pendidikan Reguler</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        @php
            $rubrikReguler = [
                ['dosen.r_01_perkuliahan_teori', 'Perkuliahan Teori'],
                ['dosen.r_02_perkuliahan_praktikum', 'Perkuliahan Praktikum'],
                ['dosen.r_03_membimbing_pencapaian_kompetensi', 'Memb. Capaian Kompetensi'],
                ['dosen.r_04_membimbing_pendampingan_ukom', 'Memb. Pendamping UKOM'],
                ['dosen.r_05_membimbing_praktik_pkk_pbl_klinik', 'Memb. Praktik Klinik'],
                ['dosen.r_06_menguji_ujian_osca', 'Menguji Ujian OSCA'],
                ['dosen.r_07_membimbing_skripsi_lta_la_profesi', 'Memb. Skripsi/LTA/Profesi'],
                ['dosen.r_08_menguji_seminar_proposal_kti_lta_skripsi', 'Meng. Sempro. Skripsi'],
                ['dosen.r_09_menguji_seminar_hasil_kti_lta_skripsi', 'Meng. Semhas. Skripsi'],
                ['dosen.r_010_menulis_buku_ajar_berisbn', 'Menulis Buku ISBN'],
                ['dosen.r_011_mengembangkan_modul_berisbn', 'Mengemb. Modul ISBN'],
                ['dosen.r_012_membimbing_pkm', 'Membimbing PKM'],
            ];
        @endphp
        @foreach($rubrikReguler as $rubrik)
            <div class="menu-item">
                <a class="menu-link {{ set_active($rubrik[0]) }}" href="{{ route_metronic($rubrik[0]) }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">{{ $rubrik[1] }}</span>
                </a>
            </div>
        @endforeach
    </div>
</div>

{{-- Pendidikan Insidental --}}
@php
    $activeIncidental = set_active(['dosen.r_013_orasi_ilmiah_narasumber_bidang_ilmu','dosen.r_014_karya_inovasi']);
    $isOpenIncidental = ($activeIncidental == 'active' || $activeIncidental == 'menu-open') ? 'hover show' : '';
@endphp
<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ $isOpenIncidental }}">
    <span class="menu-link">
        <span class="menu-icon"><i class="ki-duotone ki-teacher fs-2"><span class="path1"></span><span class="path2"></span></i></span>
        <span class="menu-title">Pendidikan Insidental</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        <div class="menu-item">
            <a class="menu-link {{ set_active('dosen.r_013_orasi_ilmiah_narasumber_bidang_ilmu') }}" href="{{ route_metronic('dosen.r_013_orasi_ilmiah_narasumber_bidang_ilmu') }}">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Orasi Ilmiah Narasumber</span>
            </a>
        </div>
        <div class="menu-item">
            <a class="menu-link {{ set_active('dosen.r_014_karya_inovasi') }}" href="{{ route_metronic('dosen.r_014_karya_inovasi') }}">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Karya Inovasi</span>
            </a>
        </div>
    </div>
</div>

{{-- Pelaksanaan Penelitian --}}
@php
    $activeResearch = set_active(['dosen.r_015_menulis_karya_ilmiah_dipublikasikan','dosen.r_016_naskah_buku_bahasa_terbit_edar_inter','dosen.r_017_naskah_buku_bahasa_terbit_edar_nas']);
    $isOpenResearch = ($activeResearch == 'active' || $activeResearch == 'menu-open') ? 'hover show' : '';
@endphp
<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ $isOpenResearch }}">
    <span class="menu-link">
        <span class="menu-icon"><i class="ki-duotone ki-chart-line-up fs-2"><span class="path1"></span><span class="path2"></span></i></span>
        <span class="menu-title">Pelaksanaan Penelitian</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        <div class="menu-item">
            <a class="menu-link {{ set_active('dosen.r_015_menulis_karya_ilmiah_dipublikasikan') }}" href="{{ route_metronic('dosen.r_015_menulis_karya_ilmiah_dipublikasikan') }}">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Karya Ilmiah Dipublikasi</span>
            </a>
        </div>
        <div class="menu-item">
            <a class="menu-link {{ set_active('dosen.r_016_naskah_buku_bahasa_terbit_edar_inter') }}" href="{{ route_metronic('dosen.r_016_naskah_buku_bahasa_terbit_edar_inter') }}">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Naskah Buku Internasional</span>
            </a>
        </div>
        <div class="menu-item">
            <a class="menu-link {{ set_active('dosen.r_017_naskah_buku_bahasa_terbit_edar_nas') }}" href="{{ route_metronic('dosen.r_017_naskah_buku_bahasa_terbit_edar_nas') }}">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Naskah Buku Nasional</span>
            </a>
        </div>
    </div>
</div>

{{-- Pelaksanaan Pengabdian --}}
@php
    $activeCommunity = set_active(['dosen.r_018_mendapat_hibah_pkm','dosen.r_019_latih_nyuluh_natar_ceramah_warga']);
    $isOpenCommunity = ($activeCommunity == 'active' || $activeCommunity == 'menu-open') ? 'hover show' : '';
@endphp
<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ $isOpenCommunity }}">
    <span class="menu-link">
        <span class="menu-icon"><i class="ki-duotone ki-people fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
        <span class="menu-title">Pelaksanaan Pengabdian</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        <div class="menu-item">
            <a class="menu-link {{ set_active('dosen.r_018_mendapat_hibah_pkm') }}" href="{{ route_metronic('dosen.r_018_mendapat_hibah_pkm') }}">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Mendapatkan Hibah PKM</span>
            </a>
        </div>
        <div class="menu-item">
            <a class="menu-link {{ set_active('dosen.r_019_latih_nyuluh_natar_ceramah_warga') }}" href="{{ route_metronic('dosen.r_019_latih_nyuluh_natar_ceramah_warga') }}">
                <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                <span class="menu-title">Latihan Pada Masyarakat</span>
            </a>
        </div>
    </div>
</div>

{{-- Penunjang Akademik Dosen --}}
@php
    $activeAcademicSupport = set_active([
        'dosen.r_020_assessor_bkd_lkd','dosen.r_021_reviewer_eclere_penelitian_dosen','dosen.r_022_reviewer_eclere_penelitian_mhs',
        'dosen.r_023_auditor_mutu_assessor_akred_internal','dosen.r_024_tim_akred_prodi_dan_direktorat','dosen.r_025_kepanitiaan_kegiatan_institusi',
        'dosen.r_026_pengelola_jurnal_buletin','dosen.r_027_keanggotaan_senat','dosen.r_028_melaksanakan_pengembangan_diri',
        'dosen.r_029_memperoleh_penghargaan','dosen.r_030_pengelola_kepk'
    ]);
    $isOpenAcademicSupport = ($activeAcademicSupport == 'active' || $activeAcademicSupport == 'menu-open') ? 'hover show' : '';
@endphp
<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ $isOpenAcademicSupport }}">
    <span class="menu-link">
        <span class="menu-icon"><i class="ki-duotone ki-award fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></span>
        <span class="menu-title">Penunjang Akademik Dosen</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        @php
            $rubrikSupport = [
                ['dosen.r_020_assessor_bkd_lkd', 'Assesor BKD/LKD'],
                ['dosen.r_021_reviewer_eclere_penelitian_dosen', 'Rev. EC Dosen'],
                ['dosen.r_022_reviewer_eclere_penelitian_mhs', 'Rev. EC Mahasiswa'],
                ['dosen.r_023_auditor_mutu_assessor_akred_internal', 'Auditor Mutu Internal'],
                ['dosen.r_024_tim_akred_prodi_dan_direktorat', 'Tim Akred. Prodi/Rektorat'],
                ['dosen.r_025_kepanitiaan_kegiatan_institusi', 'Panitia Kegiatan Institusi'],
                ['dosen.r_026_pengelola_jurnal_buletin', 'Pengelola Jurnal/Buletin'],
                ['dosen.r_027_keanggotaan_senat', 'Keanggotaan Senat'],
                ['dosen.r_028_melaksanakan_pengembangan_diri', 'Melaks. Pengembangan Diri'],
                ['dosen.r_029_memperoleh_penghargaan', 'Memperoleh Penghargaan'],
                ['dosen.r_030_pengelola_kepk', 'Pengelola KEPK'],
            ];
        @endphp
        @foreach($rubrikSupport as $rubrik)
            <div class="menu-item">
                <a class="menu-link {{ set_active($rubrik[0]) }}" href="{{ route_metronic($rubrik[0]) }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">{{ $rubrik[1] }}</span>
                </a>
            </div>
        @endforeach
    </div>
</div>

<div class="menu-item pt-5">
    <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Laporan Remunerasi</span></div>
</div>

<div class="menu-item">
    <a class="menu-link {{ set_active('dosen.cetakLaporan') }}" href="{{ route_metronic('dosen.cetakLaporan') }}" target="_blank">
        <span class="menu-icon"><i class="ki-duotone ki-document fs-2"><span class="path1"></span><span class="path2"></span></i></span>
        <span class="menu-title">Cetak Borang Remun</span>
    </a>
</div>

<div class="menu-item">
    <a class="menu-link {{ set_active('dosen.riwayatKinerja') }}" href="{{ route_metronic('dosen.riwayatKinerja') }}">
        <span class="menu-icon"><i class="ki-duotone ki-time fs-2"><span class="path1"></span><span class="path2"></span></i></span>
        <span class="menu-title">Riwayat Kinerja</span>
    </a>
</div>

{{-- Logout Dosen --}}
<div class="menu-item pt-5">
    <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Sesi</span></div>
</div>
<div class="menu-item">
    <a class="menu-link" href="{{ route_metronic('logoutDosen') }}">
        <span class="menu-icon"><i class="ki-duotone ki-exit-right fs-2"><span class="path1"></span><span class="path2"></span></i></span>
        <span class="menu-title text-danger">Logout Dosen</span>
    </a>
</div>
