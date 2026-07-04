@extends('layouts.metronic.app')
@section('subTitle','Data Jabatan DS')
@section('page','Data Jabatan DS')
@section('subPage','Semua Data Jabatan DS')
@section('menu','Data Jabatan DS')
@section('breadcrumb','Data Jabatan DS')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Jabatan DS" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route_metronic('jabatan_ds.create') }}" class="btn btn-primary">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Jabatan DS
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

                <div class="notice d-flex bg-light-info rounded border-info border border-dashed p-6 mb-6 flex-wrap align-items-center justify-content-between gap-4">
                    <div class="d-flex align-items-center gap-4">
                        <i class="ki-duotone ki-information-5 fs-2tx text-info"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        <div>
                            <div class="fw-bold text-gray-900">Pengaturan PIR Masal</div>
                            <div class="text-gray-600 fs-7">Nilai PIR yang diisi akan diterapkan ke seluruh jabatan DS.</div>
                        </div>
                    </div>
                    <form action="{{ route_metronic('jabatan_ds.update_all_pir') }}" method="POST" class="form-bulk-pir d-flex align-items-center gap-3 mb-0">
                        {{ csrf_field() }} {{ method_field('PATCH') }}
                        <div class="input-group w-auto">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control form-control-solid" id="bulk_pir" name="pir" value="" placeholder="Masukkan nilai PIR">
                        </div>
                        <button type="submit" class="btn btn-success btnSubmitBulk">
                            <i class="ki-duotone ki-check fs-2"></i>
                            Simpan PIR
                        </button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Nama Jabatan DS</th>
                                <th class="text-center">Grade</th>
                                <th class="text-center">Harga Point DS</th>
                                <th class="text-center">Gaji BLU</th>
                                <th class="text-center">PIR</th>
                                <th class="text-center">Maks. Kelebihan Poin</th>
                                <th class="text-center">Job Value</th>
                                <th class="text-center rounded-end pe-4" style="width:200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($jabatands as $index => $jabatands)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $jabatands->nama_jabatan_ds }}</td>
                                    <td class="text-center">{{ $jabatands->grade ?? '-' }}</td>
                                    <td class="text-center">Rp. {{ number_format($jabatands->harga_point_ds) ?? '-' }},-</td>
                                    <td class="text-center">Rp. {{ number_format($jabatands->gaji_blu) ?? '-' }},-</td>
                                    <td class="text-center">Rp. {{ number_format($jabatands->pir) ?? '-' }},-</td>
                                    <td class="text-center">{{ ($jabatands->maksimum_kelebihan_poin !== null && $jabatands->maksimum_kelebihan_poin !== '') ? number_format($jabatands->maksimum_kelebihan_poin, 0, ',', '.') : '-' }}</td>
                                    <td class="text-center">{{ ($jabatands->job_value !== null && $jabatands->job_value !== '') ? 'Rp. ' . number_format($jabatands->job_value) . ',-' : '-' }}</td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route_metronic('jabatan_ds.edit', [$jabatands->slug]) }}" class="btn btn-sm btn-light-primary">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('jabatan_ds.delete', [$jabatands->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Jabatan DS?"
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

        $(document).on('submit', '.form-bulk-pir', function (event) {
            event.preventDefault();
            var $form = $(this);
            var $btn = $form.find('.btnSubmitBulk');
            var originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm align-middle me-2"></span>Menyimpan...');

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function (res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: (res && res.text) ? res.text : 'Nilai PIR berhasil disimpan.',
                        confirmButtonText: 'OK',
                        allowOutsideClick: false,
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn btn-primary' }
                    }).then(function () {
                        window.location.href = (res && res.url) ? res.url : window.location.href;
                    });
                },
                error: function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.text) ? xhr.responseJSON.text : 'Terjadi kesalahan saat menyimpan PIR.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: msg,
                        confirmButtonText: 'Mengerti',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn btn-danger' }
                    });
                    $btn.prop('disabled', false).html(originalHtml);
                }
            });
        });
    </script>
@endpush
