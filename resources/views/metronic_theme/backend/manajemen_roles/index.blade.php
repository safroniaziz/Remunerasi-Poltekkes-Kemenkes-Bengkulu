@extends('layouts.metronic.app')
@section('subTitle','Data Role')
@section('page','Data Role')
@section('subPage','Semua Data Role')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Role" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Role
                    </button>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Nama Role</th>
                                <th>Permissions</th>
                                <th class="text-center rounded-end pe-4" style="width:320px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($roles as $index => $role)
                                <tr>
                                    <td class="ps-4">{{ $index+1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $role->name }}</td>
                                    <td>
                                        @foreach ($role->permissions as $permIndex => $permission)
                                            <span class="badge badge-light-success me-1 mb-1">
                                                {{ $permIndex + 1 }}. {{ $permission->name }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="{{ route_metronic('manajemen_role.detail',[$role->id]) }}" class="btn btn-sm btn-light-success">
                                                <i class="ki-duotone ki-eye fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>Detail Permissions
                                            </a>
                                            <button type="button" class="btn btn-sm btn-light-primary btn-edit"
                                                data-id="{{ $role->id }}"
                                                data-url="{{ url_metronic('manajemen_role/'.$role->id.'/edit') }}">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('manajemen_role.delete',[$role->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Role?"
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
        @include('backend/manajemen_roles.partials.modal_add')
        @include('backend/manajemen_roles.partials.modal_edit')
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
            var url = $(this).data('url');
            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#role_id_edit').val(data.id);
                    $('#name_edit').val(data.name);
                    showMetronicModal('modal_edit');
                },
                error: function () {
                    metronicAjaxError('Gagal mengambil data role.');
                }
            });
        });
    </script>
@endpush
