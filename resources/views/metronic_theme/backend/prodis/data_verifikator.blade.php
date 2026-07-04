@extends('layouts.metronic.app')
@section('subTitle','Data Verifikator Program Studi')
@section('page','Data Verifikator Program Studi')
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
                    <div class="card-header pt-7">
                        <div class="card-title">
                            <h3 class="fw-bold text-gray-900 m-0">
                                <i class="ki-duotone ki-user-tick fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                Data Verifikator Program Studi
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        @if ($prodi->verifikator_nip != null)
                            @include('backend.prodis._verifikator')
                        @else
                            @include('backend.prodis._form_verifikator')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
@endpush
