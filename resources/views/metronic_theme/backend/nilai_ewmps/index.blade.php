@extends('layouts.metronic.app')
@section('subTitle','Data Nilai EWMP')
@section('page','Data Nilai EWMP')
@section('subPage','Semua Data Nilai EWMP')
@section('menu','Data Nilai EWMP')
@section('breadcrumb','Data Nilai EWMP')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Nilai EWMP" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route_metronic('nilai_ewmp.create') }}" class="btn btn-primary">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Nilai EWMP
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success d-flex align-items-center p-5 mb-6">
                        <i class="ki-duotone ki-shield-tick fs-2hx text-success me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        <div><strong>Berhasil:</strong> {{ $message }}</div>
                    </div>
                @elseif ($message = Session::get('error'))
                    <div class="alert alert-danger d-flex align-items-center p-5 mb-6">
                        <i class="ki-duotone ki-shield-cross fs-2hx text-danger me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        <div><strong>Gagal:</strong> {{ $message }}</div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Nama Kelompok Rubrik</th>
                                <th>Nama Rubrik</th>
                                <th>Nama Tabel Rubrik</th>
                                <th>Nilai EWMP</th>
                                <th class="text-center">Maksimum Poin</th>
                                <th class="text-center">Status</th>
                                <th class="text-center rounded-end pe-4" style="width:280px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($nilaiEwmps as $index => $nilaiewmp)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td>{{ $nilaiewmp->kelompokRubrik->nama_kelompok_rubrik }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $nilaiewmp->nama_rubrik }}</td>
                                    <td>{{ $nilaiewmp->nama_tabel_rubrik }}</td>
                                    <td>{{ $nilaiewmp->ewmp }}</td>
                                    <td class="text-center">
                                        @if ($nilaiewmp->maksimum_poin !== null && $nilaiewmp->maksimum_poin !== '')
                                            <span class="badge badge-light-primary fw-bold">{{ rtrim(rtrim(number_format($nilaiewmp->maksimum_poin, 2, ',', '.'), '0'), ',') }} poin</span>
                                        @else
                                            <span class="badge badge-light" title="Tidak ada batas maksimum">Tanpa Batas</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($nilaiewmp->is_active == 1)
                                            <span class="badge badge-light-success">
                                                <i class="ki-duotone ki-check-circle fs-6 me-1"><span class="path1"></span><span class="path2"></span></i>Aktif
                                            </span>
                                        @else
                                            <span class="badge badge-light-danger">
                                                <i class="ki-duotone ki-cross-circle fs-6 me-1"><span class="path1"></span><span class="path2"></span></i>Tidak Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="{{ route_metronic('nilai_ewmp.edit', [$nilaiewmp->id]) }}" class="btn btn-sm btn-light-primary">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </a>
                                            @if ($nilaiewmp->is_active == 1)
                                                <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                    data-url="{{ route_metronic('nilai_ewmp.set_nonactive', [$nilaiewmp->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Nonaktifkan Nilai EWMP?"
                                                    data-text="Data ini akan ditandai tidak aktif."
                                                    data-confirm="Ya, nonaktifkan!">
                                                    <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Nonaktifkan
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                    data-url="{{ route_metronic('nilai_ewmp.set_active', [$nilaiewmp->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Aktifkan Nilai EWMP?"
                                                    data-text="Data ini akan ditandai aktif kembali."
                                                    data-confirm="Ya, aktifkan!">
                                                    <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Aktifkan
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('nilai_ewmp.delete', [$nilaiewmp->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Nilai EWMP?"
                                                data-text="Data yang dihapus tidak dapat dikembalikan."
                                                data-confirm="Ya, hapus!">
                                                <i class="ki-duotone ki-trash fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>Hapus
                                            </button>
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
    </script>
@endpush
