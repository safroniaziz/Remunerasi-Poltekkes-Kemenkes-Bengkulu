{{-- Dashboard --}}
<div class="menu-item">
    <a class="menu-link {{ set_active(['dashboard','metronic.dashboard']) }}" href="{{ route_metronic('metronic.dashboard') }}">
        <span class="menu-icon"><i class="ki-duotone ki-element-11 fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
        <span class="menu-title">Dashboard</span>
    </a>
</div>

@can('dashboard-verifikator')
    <div class="menu-item">
        <a class="menu-link {{ set_active('cari_dosen') }}" href="{{ route_metronic('cari_dosen') }}">
            <span class="menu-icon"><i class="ki-duotone ki-element-11 fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
            <span class="menu-title">Dashboard</span>
        </a>
    </div>
@endcan

{{-- Komponen Remunerasi --}}
@if(auth()->user()->can('read-jabatan-ds') || auth()->user()->can('read-jabatan') || auth()->user()->can('read-jabatan-dt') || auth()->user()->can('read-pegawai') || auth()->user()->can('read-kelompok-rubrik') || auth()->user()->can('read-nilai-ewmp') || auth()->user()->can('read-presensi'))
    <div class="menu-item pt-5">
        <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Komponen Remunerasi</span></div>
    </div>
@endif

@can('read-jabatan-ds')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['prodi','prodi.dosens','prodi.verifikator']) }}" href="{{ route_metronic('prodi') }}">
            <span class="menu-icon"><i class="ki-duotone ki-clipboard fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
            <span class="menu-title">Data Program Studi</span>
        </a>
    </div>
@endcan

@can('read-jabatan')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['jabatan','jabatan.create','jabatan.edit']) }}" href="{{ route_metronic('jabatan') }}">
            <span class="menu-icon"><i class="ki-duotone ki-briefcase fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Manajemen Jabatan</span>
        </a>
    </div>
@endcan

@can('read-jabatan-dt')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['jabatan_dt','jabatan_dt.create','jabatan_dt.edit']) }}" href="{{ route_metronic('jabatan_dt') }}">
            <span class="menu-icon"><i class="ki-duotone ki-briefcase fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Data Jabatan Tambahan (DT)</span>
        </a>
    </div>
@endcan

@can('read-jabatan-ds')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['jabatan_ds','jabatan_ds.create','jabatan_ds.edit']) }}" href="{{ route_metronic('jabatan_ds') }}">
            <span class="menu-icon"><i class="ki-duotone ki-chart-line fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Data Jabatan Fungsional</span>
        </a>
    </div>
@endcan

@can('read-pegawai')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['dosen','dosen.create','dosen.edit','dosen.riwayat_jabatan_fungsional','dosen.riwayat_pangkat_golongan','dosen.riwayat_jabatan_dt','metronic.dosen','metronic.dosen.create','metronic.dosen.edit','metronic.dosen.riwayat_jabatan_fungsional','metronic.dosen.riwayat_pangkat_golongan','metronic.dosen.riwayat_jabatan_dt']) }}" href="{{ route_metronic('metronic.dosen') }}">
            <span class="menu-icon"><i class="ki-duotone ki-teacher fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Manajemen Data Dosen</span>
        </a>
    </div>
@endcan

@can('read-kelompok-rubrik')
    <div class="menu-item">
        <a class="menu-link {{ set_active('kelompok_rubrik') }}" href="{{ route_metronic('kelompok_rubrik') }}">
            <span class="menu-icon"><i class="ki-duotone ki-folder fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Data Kelompok Rubrik</span>
        </a>
    </div>
@endcan

@can('read-nilai-ewmp')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['nilai_ewmp','nilai_ewmp.create','nilai_ewmp.edit']) }}" href="{{ route_metronic('nilai_ewmp') }}">
            <span class="menu-icon"><i class="ki-duotone ki-calculator fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
            <span class="menu-title">Data Nilai Ewmp</span>
        </a>
    </div>
@endcan

@can('read-presensi')
    <div class="menu-item">
        <a class="menu-link {{ set_active('presensi') }}" href="{{ route_metronic('presensi') }}">
            <span class="menu-icon"><i class="ki-duotone ki-user-tick fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></span>
            <span class="menu-title">Data presensi</span>
        </a>
    </div>
@endcan

{{-- Laporan Remunerasi --}}
@if(auth()->user()->can('view-generate-point-rubrik') || auth()->user()->can('view-point-rubrik-dosen') || auth()->user()->can('view-laporan-keuangan'))
    <div class="menu-item pt-5">
        <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Laporan Remunerasi</span></div>
    </div>
@endif

@can('view-generate-point-rubrik')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['generate_point_rubrik','detail_isian_rubrik']) }}" href="{{ route_metronic('generate_point_rubrik') }}">
            <span class="menu-icon"><i class="ki-duotone ki-arrows-loop fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Generate Point Rubrik</span>
        </a>
    </div>
@endcan

@can('view-point-rubrik-dosen')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['point_rubrik_dosen','point_rubrik_dosen.detail','point_rubrik_dosen.detail_rubrik']) }}" href="{{ route_metronic('point_rubrik_dosen') }}">
            <span class="menu-icon"><i class="ki-duotone ki-user-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></span>
            <span class="menu-title">Point Rubrik Dosen</span>
        </a>
    </div>
@endcan

@can('view-laporan-keuangan')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['laporan_keuangan']) }}" href="{{ route_metronic('laporan_keuangan') }}">
            <span class="menu-icon"><i class="ki-duotone ki-chart-line-up fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Laporan Daftar Nominatif</span>
        </a>
    </div>
@endcan

{{-- Manajemen Pengaturan --}}
@if(auth()->user()->can('read-periode') || auth()->user()->can('read-pengumumen') || auth()->user()->can('read-user'))
    <div class="menu-item pt-5">
        <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Manajemen Pengaturan</span></div>
    </div>
@endif

@can('read-periode')
    <div class="menu-item">
        <a class="menu-link {{ set_active('periode_penilaian') }}" href="{{ route_metronic('periode_penilaian') }}">
            <span class="menu-icon"><i class="ki-duotone ki-calendar fs-2"><span class="path1"></span><span class="path2"></span></i></span>
            <span class="menu-title">Periode Remunerasi</span>
        </a>
    </div>
@endcan

@can('read-pengumumen')
    <div class="menu-item">
        <a class="menu-link {{ set_active(['pengumuman','pengumuman.detail']) }}" href="{{ route_metronic('pengumuman') }}">
            <span class="menu-icon"><i class="ki-duotone ki-notification fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></span>
            <span class="menu-title">Manajemen Pengumuman</span>
        </a>
    </div>
@endcan

{{-- Manajemen Pengguna --}}
@can('read-user')
    <div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ set_active(['manajemen_permission','manajemen_role','manajemen_role.detail','manajemen_data_verifikator','manajemen_data_administrator']) == 'active' || set_active(['manajemen_permission','manajemen_role','manajemen_role.detail','manajemen_data_verifikator','manajemen_data_administrator']) == 'menu-open' ? 'hover show' : '' }}">
        <span class="menu-link">
            <span class="menu-icon"><i class="ki-duotone ki-profile-user fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
            <span class="menu-title">Manajemen Pengguna</span>
            <span class="menu-arrow"></span>
        </span>
        <div class="menu-sub menu-sub-accordion">
            <div class="menu-item">
                <a class="menu-link {{ set_active(['manajemen_permission']) }}" href="{{ route_metronic('manajemen_permission') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Permission</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link {{ set_active(['manajemen_role','manajemen_role.detail']) }}" href="{{ route_metronic('manajemen_role') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Role</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link {{ set_active(['manajemen_data_verifikator']) }}" href="{{ route_metronic('manajemen_data_verifikator') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Verifikator</span>
                </a>
            </div>
            <div class="menu-item">
                <a class="menu-link {{ set_active(['manajemen_data_administrator']) }}" href="{{ route_metronic('manajemen_data_administrator') }}">
                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                    <span class="menu-title">Administrator</span>
                </a>
            </div>
        </div>
    </div>
@endcan

{{-- Rubrik Pendidikan Reguler (Verifikator Only) --}}
@if (auth()->user()->hasRole('verifikator'))
    <div class="menu-item pt-5">
        <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Rubrik Verifikator</span></div>
    </div>

    {{-- Pendidikan Reguler --}}
    @php
        $activeReguler = set_active([
            'r_01_perkuliahan_teori','r_02_perkuliahan_praktikum','r_03_membimbing_pencapaian_kompetensi',
            'r_04_membimbing_pendampingan_ukom','r_05_membimbing_praktik_pkk_pbl_klinik','r_06_menguji_ujian_osca',
            'r_07_membimbing_skripsi_lta_la_profesi','r_08_menguji_seminar_proposal_kti_lta_skripsi',
            'r_09_menguji_seminar_hasil_kti_lta_skripsi','r_010_menulis_buku_ajar_berisbn',
            'r_011_mengembangkan_modul_berisbn','r_012_membimbing_pkm'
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
                    ['r_01_perkuliahan_teori', 'Perkuliahan Teori'],
                    ['r_02_perkuliahan_praktikum', 'Perkuliahan Praktikum'],
                    ['r_03_membimbing_pencapaian_kompetensi', 'Memb. Capaian Kompetensi'],
                    ['r_04_membimbing_pendampingan_ukom', 'Memb. Pendamping UKOM'],
                    ['r_05_membimbing_praktik_pkk_pbl_klinik', 'Memb. Praktik Klinik'],
                    ['r_06_menguji_ujian_osca', 'Menguji Ujian OSCA'],
                    ['r_07_membimbing_skripsi_lta_la_profesi', 'Memb. Skripsi/LTA/Profesi'],
                    ['r_08_menguji_seminar_proposal_kti_lta_skripsi', 'Meng. Sempro. Skripsi'],
                    ['r_09_menguji_seminar_hasil_kti_lta_skripsi', 'Meng. Semhas. Skripsi'],
                    ['r_010_menulis_buku_ajar_berisbn', 'Menulis Buku ISBN'],
                    ['r_011_mengembangkan_modul_berisbn', 'Mengemb. Modul ISBN'],
                    ['r_012_membimbing_pkm', 'Membimbing PKM'],
                ];
            @endphp
            @foreach($rubrikReguler as $rubrik)
                <div class="menu-item">
                    @if(session()->has('nama_dosen'))
                        <a class="menu-link {{ set_active($rubrik[0]) }}" href="{{ route_metronic($rubrik[0]) }}">
                            <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                            <span class="menu-title">{{ $rubrik[1] }}</span>
                        </a>
                    @else
                        <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                            <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                            <span class="menu-title text-danger">{{ $rubrik[1] }}</span>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Pendidikan Insidental --}}
    @php
        $activeIncidental = set_active(['r_013_orasi_ilmiah_narasumber_bidang_ilmu','r_014_karya_inovasi']);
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
                @if(session()->has('nama_dosen'))
                    <a class="menu-link {{ set_active('r_013_orasi_ilmiah_narasumber_bidang_ilmu') }}" href="{{ route_metronic('r_013_orasi_ilmiah_narasumber_bidang_ilmu') }}">
                        <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                        <span class="menu-title">Orasi Ilmiah Narasumber</span>
                    </a>
                @else
                    <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                        <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                        <span class="menu-title text-danger">Orasi Ilmiah Narasumber</span>
                    </a>
                @endif
            </div>
            <div class="menu-item">
                @if(session()->has('nama_dosen'))
                    <a class="menu-link {{ set_active('r_014_karya_inovasi') }}" href="{{ route_metronic('r_014_karya_inovasi') }}">
                        <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                        <span class="menu-title">Karya Inovasi</span>
                    </a>
                @else
                    <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                        <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                        <span class="menu-title text-danger">Karya Inovasi</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Pelaksanaan Penelitian --}}
    @php
        $activeResearch = set_active(['r_015_menulis_karya_ilmiah_dipublikasikan','r_016_naskah_buku_bahasa_terbit_edar_inter','r_017_naskah_buku_bahasa_terbit_edar_nas']);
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
                @if(session()->has('nama_dosen'))
                    <a class="menu-link {{ set_active('r_015_menulis_karya_ilmiah_dipublikasikan') }}" href="{{ route_metronic('r_015_menulis_karya_ilmiah_dipublikasikan') }}">
                        <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                        <span class="menu-title">Karya Ilmiah Dipublikasi</span>
                    </a>
                @else
                    <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                        <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                        <span class="menu-title text-danger">Karya Ilmiah Dipublikasi</span>
                    </a>
                @endif
            </div>
            <div class="menu-item">
                @if(session()->has('nama_dosen'))
                    <a class="menu-link {{ set_active('r_016_naskah_buku_bahasa_terbit_edar_inter') }}" href="{{ route_metronic('r_016_naskah_buku_bahasa_terbit_edar_inter') }}">
                        <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                        <span class="menu-title">Naskah Buku Internasional</span>
                    </a>
                @else
                    <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                        <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                        <span class="menu-title text-danger">Naskah Buku Internasional</span>
                    </a>
                @endif
            </div>
            <div class="menu-item">
                @if(session()->has('nama_dosen'))
                    <a class="menu-link {{ set_active('r_017_naskah_buku_bahasa_terbit_edar_nas') }}" href="{{ route_metronic('r_017_naskah_buku_bahasa_terbit_edar_nas') }}">
                        <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                        <span class="menu-title">Naskah Buku Nasional</span>
                    </a>
                @else
                    <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                        <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                        <span class="menu-title text-danger">Naskah Buku Nasional</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Pelaksanaan Pengabdian --}}
    @php
        $activeCommunity = set_active(['r_018_mendapat_hibah_pkm','r_019_latih_nyuluh_natar_ceramah_warga']);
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
                @if(session()->has('nama_dosen'))
                    <a class="menu-link {{ set_active('r_018_mendapat_hibah_pkm') }}" href="{{ route_metronic('r_018_mendapat_hibah_pkm') }}">
                        <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                        <span class="menu-title">Mendapatkan Hibah PKM</span>
                    </a>
                @else
                    <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                        <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                        <span class="menu-title text-danger">Mendapatkan Hibah PKM</span>
                    </a>
                @endif
            </div>
            <div class="menu-item">
                @if(session()->has('nama_dosen'))
                    <a class="menu-link {{ set_active('r_019_latih_nyuluh_natar_ceramah_warga') }}" href="{{ route_metronic('r_019_latih_nyuluh_natar_ceramah_warga') }}">
                        <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                        <span class="menu-title">Latihan Pada Masyarakat</span>
                    </a>
                @else
                    <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                        <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                        <span class="menu-title text-danger">Latihan Pada Masyarakat</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Penunjang Akademik Dosen --}}
    @php
        $activeAcademicSupport = set_active([
            'r_020_assessor_bkd_lkd','r_021_reviewer_eclere_penelitian_dosen','r_022_reviewer_eclere_penelitian_mhs',
            'r_023_auditor_mutu_assessor_akred_internal','r_024_tim_akred_prodi_dan_direktorat','r_025_kepanitiaan_kegiatan_institusi',
            'r_026_pengelola_jurnal_buletin','r_027_keanggotaan_senat','r_028_melaksanakan_pengembangan_diri',
            'r_029_memperoleh_penghargaan','r_030_pengelola_kepk'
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
                    ['r_020_assessor_bkd_lkd', 'Assesor BKD/LKD'],
                    ['r_021_reviewer_eclere_penelitian_dosen', 'Rev. EC Dosen'],
                    ['r_022_reviewer_eclere_penelitian_mhs', 'Rev. EC Mahasiswa'],
                    ['r_023_auditor_mutu_assessor_akred_internal', 'Auditor Mutu Internal'],
                    ['r_024_tim_akred_prodi_dan_direktorat', 'Tim Akred. Prodi/Rektorat'],
                    ['r_025_kepanitiaan_kegiatan_institusi', 'Panitia Kegiatan Institusi'],
                    ['r_026_pengelola_jurnal_buletin', 'Pengelola Jurnal/Buletin'],
                    ['r_027_keanggotaan_senat', 'Keanggotaan Senat'],
                    ['r_028_melaksanakan_pengembangan_diri', 'Melaks. Pengembangan Diri'],
                    ['r_029_memperoleh_penghargaan', 'Memperoleh Penghargaan'],
                    ['r_030_pengelola_kepk', 'Pengelola KEPK'],
                ];
            @endphp
            @foreach($rubrikSupport as $rubrik)
                <div class="menu-item">
                    @if(session()->has('nama_dosen'))
                        <a class="menu-link {{ set_active($rubrik[0]) }}" href="{{ route_metronic($rubrik[0]) }}">
                            <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                            <span class="menu-title">{{ $rubrik[1] }}</span>
                        </a>
                    @else
                        <a class="menu-link bg-light-danger" style="cursor:not-allowed">
                            <span class="menu-bullet"><span class="bullet bullet-dot bg-danger"></span></span>
                            <span class="menu-title text-danger">{{ $rubrik[1] }}</span>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- Logout --}}
<div class="menu-item pt-5">
    <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Sesi</span></div>
</div>
<div class="menu-item">
    <a class="menu-link" href="{{ route_metronic('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <span class="menu-icon"><i class="ki-duotone ki-exit-right fs-2"><span class="path1"></span><span class="path2"></span></i></span>
        <span class="menu-title text-danger">Logout</span>
    </a>
    <form id="logout-form" action="{{ route_metronic('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
