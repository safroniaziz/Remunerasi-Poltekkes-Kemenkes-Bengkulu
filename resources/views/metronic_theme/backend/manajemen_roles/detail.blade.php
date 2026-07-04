@extends('layouts.metronic.app')
@section('subTitle','Data Role Permission Detail')
@section('page','Data Role Permission Detail')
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
@push('styles')
    <link href="{{ asset('assets/select2/dist/css/select2.css') }}" rel="stylesheet" type="text/css" />
@endpush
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
                                <i class="ki-duotone ki-shield-tick fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                Data Role
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        <div class="mb-6">
                            <a href="{{ route_metronic('manajemen_role') }}" class="btn btn-sm btn-light-warning">
                                <i class="ki-duotone ki-arrow-left fs-5"><span class="path1"></span><span class="path2"></span></i>Kembali
                            </a>
                        </div>
                        <table class="table table-row-dashed table-row-gray-300 gy-4 fs-6">
                            <tbody>
                                <tr>
                                    <td class="text-gray-500 fw-semibold w-150px">Nama Role</td>
                                    <td class="text-gray-900 fw-bold">{{ $role->name }}</td>
                                </tr>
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
                                <i class="ki-duotone ki-key fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                Data Permissions
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        <form action="{{ route_metronic('manajemen_role.assign',[$role->id]) }}" method="POST" class="mb-8">
                            {{ csrf_field() }} {{ method_field('POST') }}
                            <div class="mb-5">
                                <label class="form-label">Pilih Permission</label>
                                <select name="permission_id" class="form-select form-select-solid selectPermission">
                                    <option disabled selected>-- pilih permission --</option>
                                    @foreach ($unassignedPermissions as $permission)
                                        <option value="{{ $permission->id }}">{{ $permission->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="ki-duotone ki-check-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Simpan
                            </button>
                        </form>

                        <div class="card-header border-0 px-0 pt-0 pb-4">
                            <div class="card-title">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5"><span class="path1"></span><span class="path2"></span></i>
                                    <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Permission" />
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                                <thead>
                                    <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                        <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                        <th>Nama Permission</th>
                                        <th class="text-center rounded-end pe-4" style="width:100px;">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 fw-semibold">
                                    @forelse ($role->permissions as $index => $permission)
                                        <tr>
                                            <td class="ps-4">{{ $index+1 }}</td>
                                            <td class="text-gray-900 fw-bold">{{ $permission->name }}</td>
                                            <td class="text-center pe-4">
                                                <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                    data-url="{{ route_metronic('manajemen_role.revoke',[$role->id,$permission->id]) }}"
                                                    data-method="DELETE"
                                                    data-title="Hapus Permission?"
                                                    data-text="Permission ini akan dicabut dari role."
                                                    data-confirm="Ya, hapus!">
                                                    <i class="ki-duotone ki-trash fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-danger">Data Kosong</td>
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
    <script src="{{ asset('assets/select2/dist/js/select2.full.js') }}" type="text/javascript"></script>
    <script>
        $(document).ready(function () {
            initMetronicDataTable('#table', '#searchTable');
            $(".selectPermission").select2({ placeholder: 'Masukan Nama Permission' });
        });
    </script>
@endpush
