@extends('layouts.metronic.app')
@section('subTitle','Data Verifikator Program Studi')
@section('page','Data Verifikator Program Studi')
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
@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card card-flush">
            <div class="card-header pt-7">
                <div class="card-title">
                    <h3 class="fw-bold text-gray-900 m-0">
                        <i class="ki-duotone ki-notification-bing fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        Detail Pengumuman
                    </h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <div class="mb-6">
                    <a href="{{ route_metronic('pengumuman') }}" class="btn btn-sm btn-light-warning">
                        <i class="ki-duotone ki-arrow-left fs-5"><span class="path1"></span><span class="path2"></span></i>Kembali
                    </a>
                </div>
                <table class="table table-row-dashed table-row-gray-300 gy-4 fs-6">
                    <tbody>
                        <tr>
                            <td class="text-gray-500 fw-semibold w-200px">Judul Pengumuman</td>
                            <td class="text-gray-900 fw-bold">{{ $pengumuman->judul_pengumuman }}</td>
                        </tr>
                        <tr>
                            <td class="text-gray-500 fw-semibold">Isi Pengumuman</td>
                            <td class="text-gray-800">{!! $pengumuman->isi_pengumuman !!}</td>
                        </tr>
                        <tr>
                            <td class="text-gray-500 fw-semibold">Tanggal Pengumuman</td>
                            <td class="text-gray-800">{{ $pengumuman->tanggal_pengumuman }}</td>
                        </tr>
                        <tr>
                            <td class="text-gray-500 fw-semibold">File Pengumuman</td>
                            <td>
                                @if ($pengumuman->file_pengumuman != null || $pengumuman->file_pengumuman != "")
                                    <a href="{{ route_metronic('pengumuman.download',[$pengumuman->id]) }}" class="btn btn-sm btn-light-primary">
                                        <i class="ki-duotone ki-cloud-download fs-5"><span class="path1"></span><span class="path2"></span></i>Download File
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
