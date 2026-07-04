@extends('layouts.metronic.app')
@section('subTitle','Data Verifikator')
@section('page','Data Verifikator')
@section('subPage','Semua Data Verifikator')
@section('menu','Data Verifikator')
@section('breadcrumb','Data Verifikator')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Verifikator" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Verifikator
                    </button>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Nama Verifikator</th>
                                <th>Jurusan</th>
                                <th>Email</th>
                                <th class="text-center">Ubah Password</th>
                                <th class="text-center">Status</th>
                                <th class="text-center rounded-end pe-4" style="width:320px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($users as $index => $user)
                                <tr>
                                    <td class="ps-4">{{ $index+1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $user->nama_user }}</td>
                                    <td>{{ $user->jurusan }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-light-warning" onclick="ubahPassword({{ $user->id }})">
                                            <i class="ki-duotone ki-key fs-5"><span class="path1"></span><span class="path2"></span></i>
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        @if ($user->is_active == 1)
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
                                            <button type="button" class="btn btn-sm btn-light-primary btn-edit"
                                                data-id="{{ $user->id }}"
                                                data-url="{{ url_metronic('manajemen_data_verifikator/'.$user->id.'/edit') }}">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </button>
                                            @if ($user->is_active == 1)
                                                <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                    data-url="{{ route_metronic('manajemen_data_verifikator.nonactive',[$user->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Nonaktifkan Verifikator?"
                                                    data-text="Verifikator ini akan ditandai tidak aktif."
                                                    data-confirm="Ya, nonaktifkan!">
                                                    <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Nonaktifkan
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                    data-url="{{ route_metronic('manajemen_data_verifikator.active',[$user->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Aktifkan Verifikator?"
                                                    data-text="Verifikator ini akan ditandai aktif kembali."
                                                    data-confirm="Ya, aktifkan!">
                                                    <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Aktifkan
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('manajemen_data_verifikator.delete',[$user->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Verifikator?"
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
        @include('backend/manajemen_data_verifikators.partials.modal_ubah_password')
        @include('backend/manajemen_data_verifikators.partials.modal_add')
        @include('backend/manajemen_data_verifikators.partials.modal_edit')
    </div>
</div>
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script>
        $(document).ready(function () {
            initMetronicDataTable('#table', '#searchTable');
        });

        function ubahPassword(id) {
            $('#id_password').val(id);
            showMetronicModal('modal_password');
        }

        $(document).on('click', '.btn-edit', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#verifikator_id_edit').val(data.id);
                    $('#nama_user_edit').val(data.nama_user);
                    $('#kodefak_edit').val(data.kodefak);
                    $('#email_edit').val(data.email);
                    $('#is_active_edit').val(data.is_active);
                    showMetronicModal('modal_edit');
                },
                error: function () {
                    metronicAjaxError('Gagal mengambil data verifikator.');
                }
            });
        });
    </script>
@endpush
