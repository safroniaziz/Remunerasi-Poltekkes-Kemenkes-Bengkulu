@extends('layouts.metronic.app')
@section('subTitle','Data Program Studi')
@section('page','Data Program Studi')
@section('subPage','Semua Data')
@section('menu','Data Program Studi')
@section('breadcrumb','Data Program Studi')
@section('login_as')
    Selamat Datang,
@endsection
@section('user-login2')
    {{ Auth::user()->nama_user }}
@endsection
@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection
@push('styles')
    @include('metronic_theme/backend/partials/_loader')
@endpush
@include('layouts.metronic.partials.datatables-assets')
@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card card-flush">
            <div class="card-header border-0 pt-6">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5"><span class="path1"></span><span class="path2"></span></i>
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Program Studi" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <a onclick="generateProdi()" href="{{ route_metronic('prodi.generate') }}" class="btn btn-primary" id="generateProdi">
                        <i class="ki-duotone ki-arrows-circle fs-2"><span class="path1"></span><span class="path2"></span></i>
                        Sinkronisasi Data SIAKAD
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div id="sync" style="display: none">
                    <div class="alert alert-primary d-flex flex-column align-items-center text-center p-6 mb-6">
                        <div class="loader mb-3">
                            <div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
                        </div>
                        <h4 class="fw-bold text-primary mb-1">Proses Sinkronisasi ke SIAKAD sedang berjalan</h4>
                        <span class="text-gray-600">Harap menunggu hingga proses selesai.</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start">No</th>
                                <th>Nama Prodi</th>
                                <th>Nama Lengkap Prodi</th>
                                <th>Fakultas</th>
                                <th class="text-center">Verifikator</th>
                                <th class="text-center">Penanggung Jawab</th>
                                <th class="text-center rounded-end pe-4">Informasi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($prodis as $index => $prodi)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $prodi->nama_prodi }}</td>
                                    <td>{{ $prodi->nama_lengkap_prodi }}</td>
                                    <td>{{ $prodi->nmfak }}</td>
                                    <td class="text-center">
                                        @if($prodi->verifikator)
                                            <span class="badge badge-light-success">{{ $prodi->verifikator->nama }}</span>
                                        @else
                                            <span class="badge badge-light-danger">Belum diatur</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($prodi->penanggungJawab)
                                            <span class="badge badge-light-info">{{ $prodi->penanggungJawab->nama }}</span>
                                        @else
                                            <span class="badge badge-light-secondary">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route_metronic('prodi.verifikator', [$prodi->id_prodi]) }}" class="btn btn-sm btn-light-primary">
                                                <i class="ki-duotone ki-user-tick fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                                Verifikator
                                            </a>
                                            <a href="{{ route_metronic('prodi.dosens', [$prodi->id_prodi]) }}" class="btn btn-sm btn-light-success">
                                                <i class="ki-duotone ki-teacher fs-4"><span class="path1"></span><span class="path2"></span></i>
                                                Dosen
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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

        function generateProdi() {
            $('#generateProdi').hide();
            $('#sync').show(300);
            $('.loader').show(300);
        }
    </script>
@endpush
