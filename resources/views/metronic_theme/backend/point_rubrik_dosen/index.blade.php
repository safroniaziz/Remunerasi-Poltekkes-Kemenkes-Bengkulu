@extends('layouts.metronic.app')
@section('subTitle','Point Rubrik Dosen')
@section('page','Point Rubrik Dosen')
@section('subPage','Semua Data Point Rubrik Dosen')
@section('menu','Point Rubrik Dosen')
@section('breadcrumb','Point Rubrik Dosen')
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
        <div class="card card-flush">
            <div class="card-header border-0 pt-6">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5"><span class="path1"></span><span class="path2"></span></i>
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Dosen" />
                    </div>
                </div>
            </div>
            <div class="card-body pt-0">
                @if ($dosens->isEmpty())
                    <div class="alert alert-info d-flex align-items-center p-5 mb-6">
                        <i class="ki-duotone ki-information-5 fs-2hx text-info me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        <div>Data point rubrik dosen belum tersedia. Silakan jalankan Generate Point Rubrik terlebih dahulu.</div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th class="text-center">NIP</th>
                                <th class="text-center">Nama Dosen</th>
                                <th class="text-center">Total Point</th>
                                <th class="text-center rounded-end pe-4" style="width:140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($dosens as $index => $dosen)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $dosen->nip }}</td>
                                    <td class="text-center text-gray-900 fw-bold">{{ $dosen->nama }}</td>
                                    <td class="text-center">{{ $dosen->total_point }}</td>
                                    <td class="text-center pe-4">
                                        <a href="{{ route_metronic('point_rubrik_dosen.detail', [$dosen->nip]) }}" class="btn btn-sm btn-light-success">
                                            <i class="ki-duotone ki-information-5 fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>Detail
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
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script>
        $(document).ready(function () {
            initMetronicDataTable('#table', '#searchTable');
        });
    </script>
@endpush
