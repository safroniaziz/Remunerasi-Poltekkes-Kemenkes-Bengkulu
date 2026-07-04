@extends('layouts.metronic.app')
@section('subTitle','Data Jabatan fungsional')
@section('page','Data Jabatan fungsional')
@section('subPage','Semua Data Jabatan fungsional')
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
                    <h3 class="fw-bold text-gray-900 m-0">
                        <i class="ki-duotone ki-briefcase fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                        Manajemen Data Jabatan Fungsional
                    </h3>
                </div>
                <div class="card-toolbar gap-3">
                    <a href="{{ route_metronic('dosen') }}" class="btn btn-sm btn-light-warning">
                        <i class="ki-duotone ki-arrow-left fs-5"><span class="path1"></span><span class="path2"></span></i>Kembali
                    </a>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Riwayat Jabatan Fungsional
                    </button>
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

                <div class="d-flex justify-content-end mb-5">
                    <div class="d-flex align-items-center position-relative">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5"><span class="path1"></span><span class="path2"></span></i>
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari data" />
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Nama Dosen</th>
                                <th>Jabatan Fungsional</th>
                                <th>TMT Jabatan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Ubah Status</th>
                                <th class="text-center rounded-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($pegawai->jabatanFungsionals()->orderBy('created_at','desc')->get() as $index => $jabatanfungsional)
                                <tr>
                                    <td class="ps-4">{{ $index+1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $pegawai->nama }}</td>
                                    <td>{{ $jabatanfungsional->nama_jabatan_fungsional }}</td>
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
                                    <td class="text-center">
                                        @if ($jabatanfungsional->is_active == 1)
                                            <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                data-url="{{ route_metronic('dosen.riwayat_jabatan_fungsional.set_nonactive',[$pegawai->slug, $jabatanfungsional->id]) }}"
                                                data-method="PATCH"
                                                data-title="Nonaktifkan Jabatan?"
                                                data-text="Jabatan fungsional ini akan ditandai tidak aktif."
                                                data-confirm="Ya, nonaktifkan!">
                                                <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                data-url="{{ route_metronic('dosen.riwayat_jabatan_fungsional.set_active',[$pegawai->slug, $jabatanfungsional->id]) }}"
                                                data-method="PATCH"
                                                data-title="Aktifkan Jabatan?"
                                                data-text="Jabatan fungsional ini akan ditandai aktif kembali."
                                                data-confirm="Ya, aktifkan!">
                                                <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                            data-url="{{ route_metronic('dosen.riwayat_jabatan_fungsional.delete',[$pegawai->slug, $jabatanfungsional->id]) }}"
                                            data-method="DELETE"
                                            data-title="Hapus Riwayat Jabatan?"
                                            data-text="Data yang dihapus tidak dapat dikembalikan."
                                            data-confirm="Ya, hapus!">
                                            <i class="ki-duotone ki-trash fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @include('backend/dosens.partials.modal_add')
                @include('backend/dosens.partials.modal_edit')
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

        $(document).on('change', '#is_serdos', function () {
            if ($(this).val() == 'ya') {
                $('#no_sertifikat_serdos').show(300);
            } else {
                $('#no_sertifikat_serdos').hide(300);
            }
        });
    </script>
@endpush
