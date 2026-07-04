@extends('layouts.metronic.app')
@section('subTitle','Data Riwayat Jabatan DT')
@section('page','Data Riwayat Jabatan DT')
@section('subPage','Semua Data Riwayat Jabatan DT')
@section('menu','Data Riwayat Jabatan DT')
@section('breadcrumb','Data Riwayat Jabatan DT')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Riwayat Jabatan DT" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route_metronic('riwayat_jabatan_dt.create') }}" class="btn btn-primary">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Riwayat Jabatan DT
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

                <form method="GET" class="row g-4 mb-6">
                    <div class="col-md-4">
                        <label for="nip" class="form-label">Cari NIP</label>
                        <input type="text" class="form-control form-control-solid" id="nip" name="nip" placeholder="Masukan NIP..." value="{{ $nip ?? '' }}">
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-light-primary">
                            <i class="ki-duotone ki-magnifier fs-2"><span class="path1"></span><span class="path2"></span></i>
                            Cari Data
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>NIP</th>
                                <th>Nama Riwayat Jabatan DT</th>
                                <th>TMT Riwayat Jabatan DT</th>
                                <th class="text-center">Status</th>
                                <th class="text-center rounded-end pe-4" style="width:280px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($riwayatjabatandts as $index => $riwayatjabatandt)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td>{{ $riwayatjabatandt->nip }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $riwayatjabatandt->nama_jabatan_dt ?? '-' }}</td>
                                    <td>{{ $riwayatjabatandt->tmt_jabatan_dt }}</td>
                                    <td class="text-center">
                                        @if ($riwayatjabatandt->is_active == 1)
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
                                            <a href="{{ route_metronic('riwayat_jabatan_dt.edit', [$riwayatjabatandt->slug]) }}" class="btn btn-sm btn-light-primary">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </a>
                                            @if ($riwayatjabatandt->is_active == 1)
                                                <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                    data-url="{{ route_metronic('riwayat_jabatan_dt.set_nonactive', [$riwayatjabatandt->nip]) }}"
                                                    data-method="PATCH"
                                                    data-title="Nonaktifkan Riwayat Jabatan DT?"
                                                    data-text="Data ini akan ditandai tidak aktif."
                                                    data-confirm="Ya, nonaktifkan!">
                                                    <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Nonaktifkan
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                    data-url="{{ route_metronic('riwayat_jabatan_dt.set_active', [$riwayatjabatandt->nip]) }}"
                                                    data-method="PATCH"
                                                    data-title="Aktifkan Riwayat Jabatan DT?"
                                                    data-text="Data ini akan ditandai aktif kembali."
                                                    data-confirm="Ya, aktifkan!">
                                                    <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Aktifkan
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('riwayat_jabatan_dt.delete', [$riwayatjabatandt->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Riwayat Jabatan DT?"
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
