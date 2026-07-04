@extends('layouts.metronic.app')
@section('subTitle','Data Periode Penilaian')
@section('page','Data Periode Penilaian')
@section('subPage','Semua Data')
@section('menu','Data Periode Penilaian')
@section('breadcrumb','Data Periode Penilaian')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Periode Penilaian" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Periode Penilaian
                    </button>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Nama Periode</th>
                                <th class="text-center">Tahun Ajaran</th>
                                <th class="text-center">Semester</th>
                                <th class="text-center">Tahun Semester</th>
                                <th class="text-center">Bulan Pembayaran</th>
                                <th>Tanggal Awal</th>
                                <th>Tanggal Akhir</th>
                                <th class="text-center">Status</th>
                                <th class="text-center rounded-end pe-4" style="width:320px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @php
                                $bulanNames = [
                                    '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
                                    '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
                                    '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                                ];
                            @endphp
                            @foreach ($periodes as $index => $periode)
                                <tr>
                                    <td class="ps-4">{{ $index+1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $periode->nama_periode }}</td>
                                    <td class="text-center">{{ $periode->tahun_ajaran }}</td>
                                    <td class="text-center">{{ $periode->semester }}</td>
                                    <td class="text-center">{{ $periode->tahun_semester }}</td>
                                    <td class="text-center">{{ $bulanNames[$periode->bulan_pembayaran] ?? '-' }}</td>
                                    <td>{{ $periode->tanggal_awal->isoFormat('DD MMMM YYYY') }}</td>
                                    <td>{{ $periode->tanggal_akhir->isoFormat('DD MMMM YYYY') }}</td>
                                    <td class="text-center">
                                        @if ($periode->is_active == 1)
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
                                            <button type="button" class="btn btn-sm btn-light-primary" onclick="editPeriode({{ $periode->id }})">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </button>
                                            @if ($periode->is_active == 1)
                                                <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                    data-url="{{ route_metronic('periode_penilaian.set_nonactive',[$periode->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Nonaktifkan Periode Penilaian?"
                                                    data-text="Periode ini akan ditandai tidak aktif."
                                                    data-confirm="Ya, nonaktifkan!">
                                                    <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Nonaktifkan
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                    data-url="{{ route_metronic('periode_penilaian.set_active',[$periode->id]) }}"
                                                    data-method="PATCH"
                                                    data-title="Aktifkan Periode Penilaian?"
                                                    data-text="Periode ini akan ditandai aktif kembali."
                                                    data-confirm="Ya, aktifkan!">
                                                    <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Aktifkan
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('periode_penilaian.delete',[$periode->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Periode Penilaian?"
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
        @include('backend/periode_penilaians.partials.modal_add')
        @include('backend/periode_penilaians.partials.modal_edit')
    </div>
</div>
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script>
        $(document).ready(function () {
            initMetronicDataTable('#table', '#searchTable');
        });

        function editPeriode(id) {
            var url = "{{ url_metronic('manajemen_data_periode') }}/" + id + '/edit';
            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#periode_id_edit').val(data.id);
                    $('#nama_periode_edit').val(data.nama_periode);
                    $('#semester_edit').val(data.semester);
                    $('#tahun_ajaran_edit').val(data.tahun_ajaran);
                    $('#bulan_edit').val(data.bulan);
                    $('#bulan_pembayaran_edit').val(data.bulan_pembayaran);
                    $('#tanggal_akhir_edit').val(data.tanggal_akhir);
                    $('#tanggal_awal_edit').val(data.tanggal_awal);
                    showMetronicModal('modal_edit');
                },
                error: function () {
                    metronicAjaxError('Gagal mengambil data periode penilaian.');
                }
            });
            return false;
        }
    </script>
@endpush
