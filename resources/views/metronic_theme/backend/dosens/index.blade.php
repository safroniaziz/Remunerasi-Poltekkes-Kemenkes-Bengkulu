@extends('layouts.metronic.app')

@section('title', 'Data Dosen')
@section('menu', 'Manajemen Data Dosen')
@section('breadcrumb', 'Data Dosen')

@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection

@push('styles')
    @include('metronic_theme/backend/partials/_loader')
@endpush

@include('layouts.metronic.partials.datatables-assets')

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card card-flush">
            <div class="card-header align-items-center py-5 gap-2 gap-md-5 border-0">
                <div class="card-title">
                    <form method="GET" id="pencarian" class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4"><span class="path1"></span><span class="path2"></span></i>
                        <input type="text" class="form-control form-control-solid w-250px ps-12" id="nama" name="nama" placeholder="Cari nama atau nomor dosen" value="{{ $nama }}">
                    </form>
                </div>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-3">
                    <button type="submit" form="pencarian" class="btn btn-light-primary btn-sm">
                        <i class="ki-duotone ki-magnifier fs-2"><span class="path1"></span><span class="path2"></span></i>
                        Cari Data
                    </button>
                    <a href="{{ route_metronic('metronic.dosen.create') }}" class="btn btn-success btn-sm" id="create">
                        <i class="ki-duotone ki-plus fs-2"></i>
                        Tambah Data
                    </a>
                    <a onclick="generateDosen()" href="{{ route_metronic('metronic.dosen.generateSiakad') }}" class="btn btn-primary btn-sm" id="generate">
                        <i class="ki-duotone ki-arrows-loop fs-2"><span class="path1"></span><span class="path2"></span></i>
                        Sinkronisasi Data Siakad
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

                <div id="sync" style="display: none" class="mb-6">
                    <div class="alert alert-warning d-flex flex-column align-items-center text-center p-6">
                        <div class="loader mb-3">
                            <div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
                        </div>
                        <h4 class="fw-bold mb-1">Proses Sinkronisasi Ke SIAKAD sedang berjalan</h4>
                        <span class="text-gray-700">Harap menunggu hingga proses selesai.</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start">No</th>
                                <th>Nama Lengkap</th>
                                <th class="text-center">Jenis Kelamin</th>
                                <th class="text-center">Aktif</th>
                                <th class="text-center">Jabatan Fungsional</th>
                                <th class="text-center">Jabatan DT</th>
                                <th class="text-center">Pangkat & Golongan</th>
                                <th class="text-center rounded-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($dosens as $key => $dosen)
                                <tr class="{{ $dosen->jurusan == null || $dosen->jurusan == '' ? 'bg-light-danger' : '' }}">
                                    <td class="ps-4">{{ $dosens->firstItem() + $key }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-gray-900 fw-bold">{{ $dosen->nama }}</span>
                                            <div class="d-flex flex-wrap gap-1 mt-2">
                                                <span class="badge badge-light-success">NIP: {{ $dosen->nip ?? '-' }}</span>
                                                <span class="badge badge-light-primary">Jurusan: {{ $dosen->jurusan ?? '-' }}</span>
                                                <span class="badge badge-light-info">Homebase: {{ $dosen->prodi->nama_prodi ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if ($dosen->jenis_kelamin == 'L')
                                            <span class="badge badge-light-primary">Laki-Laki</span>
                                        @elseif($dosen->jenis_kelamin == 'P')
                                            <span class="badge badge-light-warning">Perempuan</span>
                                        @else
                                            <span class="badge badge-light-danger">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($dosen->is_active == 1)
                                            <button type="button" class="btn btn-sm btn-light-success btn-action"
                                                data-url="{{ route_metronic('metronic.dosen.set_nonactive', [$dosen->nip]) }}"
                                                data-method="PATCH"
                                                data-title="Nonaktifkan Dosen?"
                                                data-text="Dosen ini akan ditandai tidak aktif."
                                                data-confirm="Ya, nonaktifkan!"
                                                title="Klik untuk nonaktifkan">
                                                <i class="ki-duotone ki-toggle-on-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Aktif
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light-warning btn-action"
                                                data-url="{{ route_metronic('metronic.dosen.set_active', [$dosen->nip]) }}"
                                                data-method="PATCH"
                                                data-title="Aktifkan Dosen?"
                                                data-text="Dosen ini akan ditandai aktif kembali."
                                                data-confirm="Ya, aktifkan!"
                                                title="Klik untuk aktifkan">
                                                <i class="ki-duotone ki-toggle-off-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Nonaktif
                                            </button>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route_metronic('metronic.dosen.riwayat_jabatan_fungsional', [$dosen->slug]) }}" class="text-hover-primary">
                                            {{ $dosen->total_jabatan_fungsional_aktif > 0 ? $dosen->nama_jabatan_fungsional_aktif : '-' }}
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route_metronic('metronic.dosen.riwayat_jabatan_dt', [$dosen->slug]) }}" class="text-hover-primary">
                                            {{ $dosen->total_jabatan_dt_aktif > 0 ? $dosen->nama_jabatan_dt_aktif : '-' }}
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route_metronic('metronic.dosen.riwayat_pangkat_golongan', [$dosen->slug]) }}" class="text-hover-primary">
                                            {{ $dosen->total_pangkat_golongan_aktif > 0 ? $dosen->nama_pangkat_golongan_aktif : '-' }}
                                        </a>
                                    </td>
                                    <td class="text-center pe-4">
                                        <a href="{{ route_metronic('metronic.dosen.edit', [$dosen->slug]) }}" class="btn btn-sm btn-light-primary">
                                            <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-5">
                    {{ $dosens->appends(request()->has('nama') ? ['nama' => $nama] : [])->links('pagination::bootstrap-4') }}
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
            $('#table').DataTable({
                responsive: true,
                paging: false,
                searching: false,
                info: false,
                order: [],
            });
        });

        function generateDosen() {
            $('#pencarian').hide();
            $('#create').hide();
            $('#generate').hide();
            $('#sync').show(300);
            $('.loader').show(300);
        }
    </script>
@endpush
