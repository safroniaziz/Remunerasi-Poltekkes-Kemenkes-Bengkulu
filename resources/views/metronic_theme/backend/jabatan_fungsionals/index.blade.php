@extends('layouts.metronic.app')
@section('subTitle','Data Jabatan Fungsional')
@section('page','Data Jabatan Fungsional')
@section('subPage','Semua Data Jabatan Fungsional')
@section('menu','Data Jabatan Fungsional')
@section('breadcrumb','Data Jabatan Fungsional')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Jabatan Fungsional" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route_metronic('jabatan_fungsional.create') }}" class="btn btn-primary">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Jabatan Fungsional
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
                                <th>NIP</th>
                                <th>Nama Jabatan Fungsional</th>
                                <th>TMT Jabatan Fungsional</th>
                                <th class="text-center">Status</th>
                                <th class="text-center rounded-end pe-4" style="width:280px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($jabatanfungsionals as $index => $jabatanfungsional)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td>{{ $jabatanfungsional->nip }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $jabatanfungsional->nama_jabatan_fungsional }}</td>
                                    <td>{{ $jabatanfungsional->tmt_jabatan_fungsional->isoFormat('dddd, D MMMM Y') }}</td>
                                    <td class="text-center">
                                        @if ($jabatanfungsional->is_active == 1)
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
                                            <a href="{{ route_metronic('jabatan_fungsional.edit', [$jabatanfungsional->slug]) }}" class="btn btn-sm btn-light-primary">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </a>
                                            @if ($jabatanfungsional->is_active == 1)
                                                <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                    data-url="{{ route_metronic('jabatan_fungsional.set_nonactive', [$jabatanfungsional->nip]) }}"
                                                    data-method="PATCH"
                                                    data-title="Nonaktifkan Jabatan Fungsional?"
                                                    data-text="Data ini akan ditandai tidak aktif."
                                                    data-confirm="Ya, nonaktifkan!">
                                                    <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Nonaktifkan
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                    data-url="{{ route_metronic('jabatan_fungsional.set_active', [$jabatanfungsional->nip]) }}"
                                                    data-method="PATCH"
                                                    data-title="Aktifkan Jabatan Fungsional?"
                                                    data-text="Data ini akan ditandai aktif kembali."
                                                    data-confirm="Ya, aktifkan!">
                                                    <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Aktifkan
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('jabatan_fungsional.delete', [$jabatanfungsional->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Jabatan Fungsional?"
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
