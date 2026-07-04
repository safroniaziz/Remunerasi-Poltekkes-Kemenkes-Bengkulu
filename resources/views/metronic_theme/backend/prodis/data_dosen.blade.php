@extends('layouts.metronic.app')
@section('subTitle','Data Dosen Program Studi')
@section('page','Data Dosen Program Studi')
@section('subPage','Semua Data')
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
            <div class="col-md-5">
                <div class="card card-flush h-100">
                    <div class="card-header pt-7">
                        <div class="card-title">
                            <h3 class="fw-bold text-gray-900 m-0">
                                <i class="ki-duotone ki-book fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                Informasi Program Studi
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        <div class="mb-6">
                            <a href="{{ route_metronic('prodi') }}" class="btn btn-sm btn-light-warning">
                                <i class="ki-duotone ki-arrow-left fs-5"><span class="path1"></span><span class="path2"></span></i>Kembali
                            </a>
                        </div>
                        <table class="table table-row-dashed table-row-gray-300 gy-4 fs-6">
                            <tbody>
                                <tr><td class="text-gray-500 fw-semibold w-175px">Id Prodi</td><td class="text-gray-900 fw-bold">{{ $prodi->id_prodi }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Kode Jenjang</td><td class="text-gray-800">{{ $prodi->kdjen }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Kode Prodi</td><td class="text-gray-800">{{ $prodi->kdpst }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Nama Jenjang</td><td class="text-gray-800">{{ $prodi->nama_jenjang }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Nama Prodi</td><td class="text-gray-800">{{ $prodi->nama_prodi }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Nama Lengkap Prodi</td><td class="text-gray-800">{{ $prodi->nama_lengkap_prodi }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Kode Fakultas</td><td class="text-gray-800">{{ $prodi->kodefak }}</td></tr>
                                <tr><td class="text-gray-500 fw-semibold">Nama Fakultas</td><td class="text-gray-800">{{ $prodi->nmfak }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card card-flush h-100">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <h3 class="fw-bold text-gray-900 m-0">
                                <i class="ki-duotone ki-teacher fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                Data Dosen Program Studi
                            </h3>
                        </div>
                        <div class="card-toolbar">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5"><span class="path1"></span><span class="path2"></span></i>
                                <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Dosen" />
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                                <thead>
                                    <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                        <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                        <th>Nama Dosen</th>
                                        <th>Program Studi</th>
                                        <th class="rounded-end pe-4">Fakultas</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 fw-semibold">
                                    @forelse ($dosens as $index => $dosen)
                                        <tr>
                                            <td class="ps-4">{{ $index+1 }}</td>
                                            <td class="text-gray-900 fw-bold">{{ $dosen->nama }}</td>
                                            <td>{{ $dosen->prodi->nama_prodi }}</td>
                                            <td class="pe-4">{{ $dosen->prodi->nmfak }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-danger">Data Kosong</td>
                                        </tr>
                                    @endforelse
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
