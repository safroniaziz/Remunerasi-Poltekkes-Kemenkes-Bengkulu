@extends('layouts.metronic.app')
@section('subTitle','Data Pengumuman')
@section('page','Data Pengumuman')
@section('subPage','Semua Data Pengumuman')
@section('menu','Data Pengumuman')
@section('breadcrumb','Data Pengumuman')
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
                        <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari Pengumuman" />
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add">
                        <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Tambah Pengumuman
                    </button>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:60px;">No</th>
                                <th>Judul Pengumuman</th>
                                <th>Isi Pengumuman</th>
                                <th>Tanggal Pengumuman</th>
                                <th>File Pengumuman</th>
                                <th class="text-center rounded-end pe-4" style="width:320px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($pengumumans as $index => $pengumuman)
                                <tr>
                                    <td class="ps-4">{{ $index+1 }}</td>
                                    <td class="text-gray-900 fw-bold">{{ $pengumuman->judul_pengumuman }}</td>
                                    <td>
                                        {!! $pengumuman->short_isi_pengumuman !!}
                                        <a href="{{ route_metronic('pengumuman.detail',[$pengumuman->id]) }}" class="text-primary fw-semibold">Selengkapnya</a>
                                    </td>
                                    <td>{{ $pengumuman->tanggal_pengumuman->isoFormat('dddd, DD MMMM YYYY') }}</td>
                                    <td>
                                        @if ($pengumuman->file_pengumuman != null && $pengumuman->file_pengumuman != "")
                                            <a href="{{ route_metronic('pengumuman.download',[$pengumuman->id]) }}" class="btn btn-sm btn-light-primary">
                                                <i class="ki-duotone ki-file-down fs-5"><span class="path1"></span><span class="path2"></span></i>Download File
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="{{ route_metronic('pengumuman.detail',[$pengumuman->id]) }}" class="btn btn-sm btn-light-success">
                                                <i class="ki-duotone ki-eye fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>Detail
                                            </a>
                                            <button type="button" class="btn btn-sm btn-light-primary" onclick="editPengumuman({{ $pengumuman->id }})">
                                                <i class="ki-duotone ki-pencil fs-5"><span class="path1"></span><span class="path2"></span></i>Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-light-danger btn-action"
                                                data-url="{{ route_metronic('pengumuman.delete',[$pengumuman->id]) }}"
                                                data-method="DELETE"
                                                data-title="Hapus Pengumuman?"
                                                data-text="Harap periksa kembali sebelum menghapus data."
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
        @include('backend/pengumumans.partials.modal_add')
        @include('backend/pengumumans.partials.modal_edit')
    </div>
</div>
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script src="{{ asset('assets/ckeditor/build/ckeditor.js') }}"></script>
    <script src="{{ asset('assets/ckeditor/script.js') }}"></script>
    <script>
        var editorPengumumanEdit = null;

        $(document).ready(function () {
            initMetronicDataTable('#table', '#searchTable');
        });

        document.getElementById('modal_edit').addEventListener('hidden.bs.modal', function () {
            if (editorPengumumanEdit) {
                editorPengumumanEdit.destroy()
                    .then(function () { editorPengumumanEdit = null; })
                    .catch(function () { editorPengumumanEdit = null; });
            }
            location.reload();
        });

        function initEditEditor(content) {
            $('#isi_pengumuman_edit').val(content);
            ClassicEditor
                .create(document.querySelector('#isi_pengumuman_edit'))
                .then(function (editor) {
                    editorPengumumanEdit = editor;
                })
                .catch(function (error) {
                    console.error(error);
                });
        }

        function editPengumuman(id) {
            var url = "{{ url_metronic('manajemen_pengumuman') }}/" + id + '/edit';
            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#pengumuman_id_edit').val(data.id);
                    $('#judul_pengumuman_edit').val(data.judul_pengumuman);
                    $('#tanggal_pengumuman_edit').val(data.tanggal_pengumuman);

                    if (editorPengumumanEdit) {
                        editorPengumumanEdit.destroy()
                            .then(function () {
                                editorPengumumanEdit = null;
                                initEditEditor(data.isi_pengumuman);
                            })
                            .catch(function () {
                                editorPengumumanEdit = null;
                                initEditEditor(data.isi_pengumuman);
                            });
                    } else {
                        initEditEditor(data.isi_pengumuman);
                    }

                    showMetronicModal('modal_edit');
                },
                error: function () {
                    metronicAjaxError('Gagal mengambil data pengumuman.');
                }
            });
            return false;
        }
    </script>
@endpush
