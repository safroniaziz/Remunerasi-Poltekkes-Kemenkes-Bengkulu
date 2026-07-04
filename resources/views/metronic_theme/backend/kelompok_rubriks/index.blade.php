@extends('layouts.metronic.app')
@section('subTitle','Data Kelompok Rubrik')
@section('page','Data Kelompok Rubrik')
@section('subPage','Semua Data Kelompok Rubrik')
@section('menu','Data Kelompok Rubrik')
@section('breadcrumb','Data Kelompok Rubrik')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Kelompok Rubrik" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Kelompok Rubrik
                    </button>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Nama Kelompok Rubrik</th>
                                <th class="text-center">Status</th>
                                <th class="text-center rounded-end pe-4" style="width:260px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($kelompokrubriks as $index => $kelompokrubrik)
                                <tr>
                                    <td class="ps-4">{{ $index+1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $kelompokrubrik->nama_kelompok_rubrik }}</td>
                                    <td class="text-center">
                                        @if ($kelompokrubrik->is_active == 1)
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
                                        <div class="d-flex justify-content-center gap-2">
                                            <button type="button" class="btn btn-sm btn-light-primary btn-edit"
                                                data-id="{{ $kelompokrubrik->id }}"
                                                data-url="{{ url_metronic('manajemen_kelompok_rubrik/'.$kelompokrubrik->id.'/edit') }}">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </button>
                                            @if ($kelompokrubrik->is_active == 1)
                                                <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                    data-url="{{ route_metronic('kelompok_rubrik.set_nonactive',[$kelompokrubrik->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Nonaktifkan Kelompok Rubrik?"
                                                    data-text="Data ini akan ditandai tidak aktif."
                                                    data-confirm="Ya, nonaktifkan!">
                                                    <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Nonaktifkan
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                    data-url="{{ route_metronic('kelompok_rubrik.set_active',[$kelompokrubrik->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Aktifkan Kelompok Rubrik?"
                                                    data-text="Data ini akan ditandai aktif kembali."
                                                    data-confirm="Ya, aktifkan!">
                                                    <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Aktifkan
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('kelompok_rubrik.delete',[$kelompokrubrik->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Kelompok Rubrik?"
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
        @include('backend/kelompok_rubriks.partials.modal_add')
        @include('backend/kelompok_rubriks.partials.modal_edit')
    </div>
</div>
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script>
        $(document).ready(function () {
            initMetronicDataTable('#table', '#searchTable');
        });

        $(document).on('click', '.btn-edit', function () {
            $.ajax({
                url: $(this).data('url'),
                type: 'GET',
                success: function (data) {
                    $('#kelompok_rubrik_id_edit').val(data.id);
                    $('#nama_kelompok_rubrik_edit').val(data.nama_kelompok_rubrik);
                    showMetronicModal('modal_edit');
                },
                error: function () {
                    metronicAjaxError('Gagal mengambil data kelompok rubrik.');
                }
            });
        });
    </script>
@endpush
