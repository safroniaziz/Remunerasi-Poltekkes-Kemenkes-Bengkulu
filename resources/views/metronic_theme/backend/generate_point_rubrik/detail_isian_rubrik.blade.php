@extends('layouts.metronic.app')
@section('subTitle','Dashboard')
@section('page','Dashboard')
@push('styles')
    <link href="{{ asset('assets/select2/dist/css/select2.css') }}" rel="stylesheet" type="text/css" />
    @include('backend/generate_point_rubrik._loader')
@endpush
@section('login_as')
    Selamat Datang,
@endsection
@section('user-login2')
    {{ Auth::user()->nama_user }}
@endsection
@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection
@include('layouts.metronic.partials.datatables-assets')
@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="row g-5 g-xl-8">
            <div class="col-md-4">
                <div class="card card-flush h-100">
                    <div class="card-header pt-7">
                        <div class="card-title">
                            <h3 class="fw-bold text-gray-900 m-0">
                                <i class="ki-duotone ki-check-circle fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                Detail Rubrik
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        <div class="mb-6">
                            <a href="{{ route_metronic('generate_point_rubrik') }}" class="btn btn-sm btn-light-warning">
                                <i class="ki-duotone ki-arrow-left fs-5"><span class="path1"></span><span class="path2"></span></i>Kembali
                            </a>
                        </div>
                        <table class="table table-row-dashed table-row-gray-300 gy-4 fs-6">
                            <tbody>
                                <tr><td class="text-gray-500 fw-semibold w-200px">Nama Rubrik</td><td class="text-gray-900 fw-bold">{{ $rekapPerRubrik->nama_rubrik }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Jumlah Data Masuk</td><td class="text-gray-800">{{ $rekapPerRubrik->jumlah_data_seluruh }} Data</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Jumlah Seluruh Point</td><td class="text-gray-800">{{ $rekapPerRubrik->jumlah_point_seluruh }} Point</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Jumlah Data Dihitung</td><td class="text-gray-800">{{ $rekapPerRubrik->jumlah_data_terhitung }} Data</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Jumlah Data Tidak Dihitung</td><td class="text-gray-800">{{ $rekapPerRubrik->jumlah_data_tidak_terhitung }} Data</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Jumlah Point Tidak Dihitung</td><td class="text-gray-800">{{ $rekapPerRubrik->jumlah_point_tidak_terhitung }} Point</td></tr>
                                <tr class="bg-light-success">
                                    <td class="text-gray-900 fw-bold">Total Point Dihitung</td>
                                    <td class="text-gray-900 fw-bolder">{{ $rekapPerRubrik->total_point }} Point</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card card-flush h-100">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <h3 class="fw-bold text-gray-900 m-0">
                                <i class="ki-duotone ki-information-5 fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                Detail Isian Rubrik {{ $rekapPerRubrik->nama_rubrik }}
                            </h3>
                        </div>
                        <div class="card-toolbar">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5"><span class="path1"></span><span class="path2"></span></i>
                                <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari data" />
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="alert alert-success d-flex align-items-center p-5 mb-6">
                            <i class="ki-duotone ki-information-5 fs-2hx text-success me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                            <div><strong>Perhatian:</strong> Data yang dimunculkan dibawah ini hanya data yang dihitung menjadi point dan rupiah</div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                                <thead>
                                    <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                        <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                        <th>Nip Dosen</th>
                                        <th>Nama Dosen</th>
                                        @if ($rekapPerRubrik->kode_rubrik == "r01_perkuliahan_teoris" || $rekapPerRubrik->kode_rubrik == "r02_perkuliahan_praktikums" || $rekapPerRubrik->kode_rubrik == "r05_membimbing_praktik_pkk_pbl_kliniks")
                                            <th class="text-center">Jumlah SKS</th>
                                            <th class="text-center">Jumlah Mahasiswa</th>
                                            <th class="text-center">Jumlah Tatap Muka</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r03_membimbing_pencapaian_kompetensis" || $rekapPerRubrik->kode_rubrik == "r04_membimbing_pendampingan_ukoms" || $rekapPerRubrik->kode_rubrik == "r06_menguji_ujian_oscas")
                                            <th class="text-center">Jumlah Mahasiswa</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r07_membimbing_skripsi_lta_la_profesis")
                                            <th class="text-center">Jumlah Mahasiswa</th>
                                            <th class="text-center">Status Pembimbing</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r08_menguji_seminar_proposal_kti_lta_skripsis" || $rekapPerRubrik->kode_rubrik == "r09_menguji_seminar_hasil_kti_lta_skripsis")
                                            <th class="text-center">Jumlah Mahasiswa</th>
                                            <th class="text-center">Jenis</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r010_menulis_buku_ajar_berisbns" || $rekapPerRubrik->kode_rubrik == "r011_mengembangkan_modul_berisbns")
                                            <th class="text-center">Judul Kegiatan</th>
                                            <th class="text-center">ISBN</th>
                                            <th class="text-center">Status Penulis</th>
                                            <th class="text-center">Jumlah Penulis</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r012_membimbing_pkms")
                                            <th class="text-center">Tingkatan PKM</th>
                                            <th class="text-center">Predikat Juara</th>
                                            <th class="text-center">Jumlah Pembimbing</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r013_orasi_ilmiah_narasumber_bidang_ilmus")
                                            <th class="text-center">Judul Kegiatan</th>
                                            <th class="text-center">Tingkatan Ke</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r014_karya_inovasis" || $rekapPerRubrik->kode_rubrik == "r015_menulis_karya_ilmiah_dipublikasikans")
                                            <th class="text-center">Judul Kegiatan</th>
                                            <th class="text-center">Status Penulis</th>
                                            <th class="text-center">Jenis Luaran</th>
                                            <th class="text-center">Jumlah Penulis</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r016_naskah_buku_bahasa_terbit_edar_inters" || $rekapPerRubrik->kode_rubrik == "r017_naskah_buku_bahasa_terbit_edar_nas")
                                            <th class="text-center">Judul Buku</th>
                                            <th class="text-center">ISBN</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r018_mendapat_hibah_pkms")
                                            <th class="text-center">Judul Hibah PKM</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r019_latih_nyuluh_natar_ceramah_wargas")
                                            <th class="text-center">Judul Kegiatan</th>
                                            <th class="text-center">Jenis Kegiatan</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r020_assessor_bkd_lkds")
                                            <th class="text-center">Jumlah Dosen</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r021_reviewer_eclere_penelitian_dosens" || $rekapPerRubrik->kode_rubrik == "r022_reviewer_eclere_penelitian_mhs")
                                            <th class="text-center">Judul Protokol Penelitian</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r023_auditor_mutu_assessor_akred_internals" || $rekapPerRubrik->kode_rubrik == "r024_tim_akred_prodi_dan_direktorats")
                                            <th class="text-center">Judul Kegiatan</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r025_kepanitiaan_kegiatan_institusis")
                                            <th class="text-center">Judul Kegiatan</th>
                                            <th class="text-center">Jabatan</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r026_pengelola_jurnal_buletins")
                                            <th class="text-center">Judul Kegiatan</th>
                                            <th class="text-center">Jabatan</th>
                                            <th class="text-center">Edisi Terbit</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r027_keanggotaan_senats" || $rekapPerRubrik->kode_rubrik == "r030_pengelola_kepks")
                                            <th class="text-center">Jabatan</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r028_melaksanakan_pengembangan_diris")
                                            <th class="text-center">Jenis Kegiatan</th>
                                        @elseif ($rekapPerRubrik->kode_rubrik == "r029_memperoleh_penghargaans")
                                            <th class="text-center">Judul Penghargaan</th>
                                        @endif
                                        <th class="text-center rounded-end pe-4">Point</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 fw-semibold">
                                    @foreach ($detailIsianRubriks as $index=> $detailIsianRubrik)
                                        <tr>
                                            <td class="ps-4">{{ $index+1 }}</td>
                                            <td>{{ $detailIsianRubrik->nip }}</td>
                                            <td class="text-gray-900 fw-bold">{{ $detailIsianRubrik->pegawai->nama }}</td>
                                            @if ($rekapPerRubrik->kode_rubrik == "r01_perkuliahan_teoris" || $rekapPerRubrik->kode_rubrik == "r02_perkuliahan_praktikums" || $rekapPerRubrik->kode_rubrik == "r05_membimbing_praktik_pkk_pbl_kliniks")
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_sks }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_mahasiswa }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_tatap_muka }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r03_membimbing_pencapaian_kompetensis" || $rekapPerRubrik->kode_rubrik == "r04_membimbing_pendampingan_ukoms" || $rekapPerRubrik->kode_rubrik == "r06_menguji_ujian_oscas")
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_mahasiswa }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r07_membimbing_skripsi_lta_la_profesis")
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_mahasiswa }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->pembimbing_ke }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r08_menguji_seminar_proposal_kti_lta_skripsis" || $rekapPerRubrik->kode_rubrik == "r09_menguji_seminar_hasil_kti_lta_skripsis")
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_mahasiswa }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jenis }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r010_menulis_buku_ajar_berisbns" || $rekapPerRubrik->kode_rubrik == "r011_mengembangkan_modul_berisbns")
                                                <td class="text-center">{{ $detailIsianRubrik->judul }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->isbn }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->penulis_ke }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_penulis }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r012_membimbing_pkms")
                                                <td class="text-center">{{ $detailIsianRubrik->tingkat_pkm }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->juara_ke }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_pembimbing }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r013_orasi_ilmiah_narasumber_bidang_ilmus")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_kegiatan }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->tingkatan_ke }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r014_karya_inovasis" || $rekapPerRubrik->kode_rubrik == "r015_menulis_karya_ilmiah_dipublikasikans")
                                                <td class="text-center">{{ $detailIsianRubrik->judul }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->penulis_ke }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jenis }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_penulis }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r016_naskah_buku_bahasa_terbit_edar_inters" || $rekapPerRubrik->kode_rubrik == "r017_naskah_buku_bahasa_terbit_edar_nas")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_buku }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->isbn }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r018_mendapat_hibah_pkms")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_hibah_pkm }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r019_latih_nyuluh_natar_ceramah_wargas")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_kegiatan }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jenis }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r020_assessor_bkd_lkds")
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_dosen }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r021_reviewer_eclere_penelitian_dosens" || $rekapPerRubrik->kode_rubrik == "r022_reviewer_eclere_penelitian_mhs")
                                                <td class="text-center">{{ $detailIsianRubrik->jumlah_protokol_penelitian }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r023_auditor_mutu_assessor_akred_internals" || $rekapPerRubrik->kode_rubrik == "r024_tim_akred_prodi_dan_direktorats")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_kegiatan }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r025_kepanitiaan_kegiatan_institusis")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_kegiatan }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jabatan }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r026_pengelola_jurnal_buletins")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_kegiatan }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->jabatan }}</td>
                                                <td class="text-center">{{ $detailIsianRubrik->edisi_terbit }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r027_keanggotaan_senats" || $rekapPerRubrik->kode_rubrik == "r030_pengelola_kepks")
                                                <td class="text-center">{{ $detailIsianRubrik->jabatan }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r028_melaksanakan_pengembangan_diris")
                                                <td class="text-center">{{ $detailIsianRubrik->jenis_kegiatan }}</td>
                                            @elseif ($rekapPerRubrik->kode_rubrik == "r029_memperoleh_penghargaans")
                                                <td class="text-center">{{ $detailIsianRubrik->judul_penghargaan }}</td>
                                            @endif
                                            <td class="text-center pe-4 fw-bold">{{ $detailIsianRubrik->point }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script>
        $(document).ready(function () {
            initMetronicDataTable('#table', '#searchTable');
        });
    </script>
@endpush
