@extends('layouts.metronic.app')
@section('subTitle','Dashboard')
@section('page','Dashboard')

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
                            <a href="{{ route_metronic('point_rubrik_dosen') }}" class="btn btn-sm btn-light-warning">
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
                                <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari rubrik" />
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
                                <thead>
                                    <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                        <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                        <th>Nama Rubrik</th>
                                        <th class="text-center">Total Point</th>
                                        <th class="text-center rounded-end pe-4">Detail</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 fw-semibold">
                                    @foreach ($dosen->riwayatPoints as $index => $riwayatPoint)
                                        <tr>
                                            <td class="ps-4">{{ $index+1 }}</td>
                                            <td class="text-gray-900 fw-bold">{{ $riwayatPoint->nama_rubrik }}</td>
                                            <td class="text-center">{{ $riwayatPoint->point }}</td>
                                            <td class="text-center pe-4">
                                                <a href="{{ route_metronic('point_rubrik_dosen.detail_rubrik',[$dosen->nip, $riwayatPoint->id]) }}" class="btn btn-sm btn-light-primary">
                                                    <i class="ki-duotone ki-magnifier fs-5"><span class="path1"></span><span class="path2"></span></i>Detail Point Per Rubrik
                                                </a>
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
