@extends('layouts.metronic.app')
@section('subTitle','Detail Borang Per RUbrik')
@section('page','Detail Borang Per RUbrik')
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
                                <i class="ki-duotone ki-magnifier fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                Informasi Dosen
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        <div class="mb-6">
                            <a href="{{ route_metronic('point_rubrik_dosen.detail',[$dosen->nip]) }}" class="btn btn-sm btn-light-warning">
                                <i class="ki-duotone ki-arrow-left fs-5"><span class="path1"></span><span class="path2"></span></i>Kembali
                            </a>
                        </div>
                        <table class="table table-row-dashed table-row-gray-300 gy-4 fs-6">
                            <tbody>
                                <tr><td class="text-gray-500 fw-semibold w-175px">NIP</td><td class="text-gray-900 fw-bold">{{ $dosen->nip }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">NIDN</td><td class="text-gray-800">{{ $dosen->nidn }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Nama Dosen</td><td class="text-gray-800">{{ $dosen->nama }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Prodi Homebase</td><td class="text-gray-800">{{ $dosen->prodi? $dosen->prodi->nama_prodi : '-' }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Jurusan</td><td class="text-gray-800">{{ $dosen->jurusan ? $dosen->jurusan : '-' }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Nomor Rekening</td><td class="text-gray-800">{{ $dosen->nomor_rekening ? $dosen->nomor_rekening : '-' }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Nomor NPWP</td><td class="text-gray-800">{{ $dosen->npwp ? $dosen->npwp : '-' }}</td></tr>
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
                                Total Point Per Dosen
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
                            <div><strong>Perhatian:</strong> Data yang dimunculkan hanya rubrik yang berisi point</div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                                @if ($kodeRubrik == "r01_perkuliahan_teoris")
                                    @include('backend/point_rubrik_dosen._r01')
                                @elseif ($kodeRubrik == "r02_perkuliahan_praktikums")
                                    @include('backend/point_rubrik_dosen._r02')
                                @elseif ($kodeRubrik == "r03_membimbing_pencapaian_kompetensis")
                                    @include('backend/point_rubrik_dosen._r03')
                                @elseif ($kodeRubrik == "r04_membimbing_pendampingan_ukoms")
                                    @include('backend/point_rubrik_dosen._r04')
                                @elseif ($kodeRubrik == "r05_membimbing_praktik_pkk_pbl_kliniks")
                                    @include('backend/point_rubrik_dosen._r05')
                                @elseif ($kodeRubrik == "r06_menguji_ujian_oscas")
                                    @include('backend/point_rubrik_dosen._r06')
                                @elseif ($kodeRubrik == "r07_membimbing_skripsi_lta_la_profesis")
                                    @include('backend/point_rubrik_dosen._r07')
                                @elseif ($kodeRubrik == "r08_menguji_seminar_proposal_kti_lta_skripsis")
                                    @include('backend/point_rubrik_dosen._r08')
                                @elseif ($kodeRubrik == "r09_menguji_seminar_hasil_kti_lta_skripsis")
                                    @include('backend/point_rubrik_dosen._r09')
                                @elseif ($kodeRubrik == "r010_menulis_buku_ajar_berisbns")
                                    @include('backend/point_rubrik_dosen._r010')
                                @elseif ($kodeRubrik == "r011_mengembangkan_modul_berisbns")
                                    @include('backend/point_rubrik_dosen._r011')
                                @elseif ($kodeRubrik == "r012_membimbing_pkms")
                                    @include('backend/point_rubrik_dosen._r012')
                                @elseif ($kodeRubrik == "r013_orasi_ilmiah_narasumber_bidang_ilmus")
                                    @include('backend/point_rubrik_dosen._r013')
                                @elseif ($kodeRubrik == "r014_karya_inovasis")
                                    @include('backend/point_rubrik_dosen._r014')
                                @elseif ($kodeRubrik == "r015_menulis_karya_ilmiah_dipublikasikans")
                                    @include('backend/point_rubrik_dosen._r015')
                                @elseif ($kodeRubrik == "r016_naskah_buku_bahasa_terbit_edar_inters")
                                    @include('backend/point_rubrik_dosen._r016')
                                @elseif ($kodeRubrik == "r017_naskah_buku_bahasa_terbit_edar_nas")
                                    @include('backend/point_rubrik_dosen._r017')
                                @elseif ($kodeRubrik == "r018_mendapat_hibah_pkms")
                                    @include('backend/point_rubrik_dosen._r018')
                                @elseif ($kodeRubrik == "r019_latih_nyuluh_natar_ceramah_wargas")
                                    @include('backend/point_rubrik_dosen._r019')
                                @elseif ($kodeRubrik == "r020_assessor_bkd_lkds")
                                    @include('backend/point_rubrik_dosen._r020')
                                @elseif ($kodeRubrik == "r021_reviewer_eclere_penelitian_dosens")
                                    @include('backend/point_rubrik_dosen._r021')
                                @elseif ($kodeRubrik == "r022_reviewer_eclere_penelitian_mhs")
                                    @include('backend/point_rubrik_dosen._r022')
                                @elseif ($kodeRubrik == "r023_auditor_mutu_assessor_akred_internals")
                                    @include('backend/point_rubrik_dosen._r023')
                                @elseif ($kodeRubrik == "r024_tim_akred_prodi_dan_direktorats")
                                    @include('backend/point_rubrik_dosen._r024')
                                @elseif ($kodeRubrik == "r025_kepanitiaan_kegiatan_institusis")
                                    @include('backend/point_rubrik_dosen._r025')
                                @elseif ($kodeRubrik == "r026_pengelola_jurnal_buletins")
                                    @include('backend/point_rubrik_dosen._r026')
                                @elseif ($kodeRubrik == "r027_keanggotaan_senats")
                                    @include('backend/point_rubrik_dosen._r027')
                                @elseif ($kodeRubrik == "r028_melaksanakan_pengembangan_diris")
                                    @include('backend/point_rubrik_dosen._r028')
                                @elseif ($kodeRubrik == "r029_memperoleh_penghargaans")
                                    @include('backend/point_rubrik_dosen._r029')
                                @elseif ($kodeRubrik == "r030_pengelola_kepks")
                                    @include('backend/point_rubrik_dosen._r030')
                                @endif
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
