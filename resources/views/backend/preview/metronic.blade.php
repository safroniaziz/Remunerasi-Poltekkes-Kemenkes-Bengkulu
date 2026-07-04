@extends('layouts.metronic.app')

@section('title', 'Preview Metronic')
@section('menu', 'Preview Template Metronic')
@section('breadcrumb', 'Metronic')

@section('sidebar')
    @if(auth()->user()->hasRole('dosen') || session()->has('nama_dosen'))
        @include('layouts.metronic.partials.sidebar_dosen')
    @else
        @include('layouts.metronic.partials.sidebar')
    @endif
@endsection

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            <div class="col-xl-4">
                <div class="card card-flush h-xl-100">
                    <div class="card-header pt-7">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-900">Status Preview</span>
                            <span class="text-gray-500 mt-1 fw-semibold fs-6">Halaman baru, tidak ganggu AdminLTE</span>
                        </h3>
                    </div>
                    <div class="card-body pt-5">
                        <div class="d-flex flex-stack mb-5">
                            <span class="text-gray-700 fw-semibold fs-6">Template</span>
                            <span class="badge badge-light-primary fs-7 fw-bold">Metronic 8</span>
                        </div>
                        <div class="d-flex flex-stack mb-5">
                            <span class="text-gray-700 fw-semibold fs-6">Bootstrap</span>
                            <span class="badge badge-light-success fs-7 fw-bold">5</span>
                        </div>
                        <div class="d-flex flex-stack">
                            <span class="text-gray-700 fw-semibold fs-6">Halaman lama</span>
                            <span class="badge badge-light-info fs-7 fw-bold">Tetap jalan</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card card-flush h-xl-100">
                    <div class="card-header pt-7">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-900">Perbandingan Template</span>
                            <span class="text-gray-500 mt-1 fw-semibold fs-6">AdminLTE lama vs Metronic baru</span>
                        </h3>
                    </div>
                    <div class="card-body pt-5">
                        <div class="table-responsive">
                            <table class="table table-row-dashed align-middle gs-0 gy-4">
                                <thead>
                                    <tr class="fw-bold text-muted bg-light">
                                        <th class="ps-4 min-w-150px rounded-start">Area</th>
                                        <th class="min-w-180px">AdminLTE Lama</th>
                                        <th class="min-w-180px rounded-end">Metronic Preview</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="ps-4 fw-bold text-gray-800">Layout</td>
                                        <td>Bootstrap 3, AdminLTE 2</td>
                                        <td>Bootstrap 5, Metronic 8</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4 fw-bold text-gray-800">Sidebar</td>
                                        <td>AdminLTE tree menu</td>
                                        <td>KT app sidebar</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4 fw-bold text-gray-800">Komponen</td>
                                        <td>Box, panel, table lama</td>
                                        <td>Card, badge, utility Bootstrap 5</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4 fw-bold text-gray-800">Risiko</td>
                                        <td>Stabil, sudah dipakai</td>
                                        <td>Aman untuk preview, belum migrasi halaman lama</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-5 g-xl-10">
            <div class="col-md-6 col-xl-3">
                <div class="card card-flush h-md-100">
                    <div class="card-body d-flex flex-column justify-content-between mt-9 bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                        <div class="mb-10">
                            <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">30</div>
                            <div class="fw-bold fs-6 text-gray-500 text-center">Contoh Rubrik</div>
                        </div>
                        <div class="m-0">
                            <div class="badge badge-light-primary fs-base">Preview statistik</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card card-flush h-md-100">
                    <div class="card-body d-flex flex-column justify-content-between mt-9 pb-0">
                        <div class="mb-10">
                            <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">128</div>
                            <div class="fw-bold fs-6 text-gray-500 text-center">Contoh Dosen</div>
                        </div>
                        <div class="m-0">
                            <div class="badge badge-light-success fs-base">Dummy display</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card card-flush h-md-100">
                    <div class="card-header pt-7">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-900">Catatan Migrasi</span>
                            <span class="text-gray-500 mt-1 fw-semibold fs-6">Langkah berikut setelah cocok</span>
                        </h3>
                    </div>
                    <div class="card-body pt-5">
                        <div class="d-flex align-items-center mb-7">
                            <span class="bullet bullet-vertical h-40px bg-primary me-5"></span>
                            <div class="flex-grow-1">
                                <div class="text-gray-800 fw-bold fs-6">Rapikan menu sesuai role Poltekkes</div>
                                <span class="text-muted fw-semibold d-block">Sidebar preview sekarang masih contoh.</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-7">
                            <span class="bullet bullet-vertical h-40px bg-success me-5"></span>
                            <div class="flex-grow-1">
                                <div class="text-gray-800 fw-bold fs-6">Migrasi satu halaman CRUD dulu</div>
                                <span class="text-muted fw-semibold d-block">Form Bootstrap 3 perlu adaptasi ke Bootstrap 5.</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="bullet bullet-vertical h-40px bg-info me-5"></span>
                            <div class="flex-grow-1">
                                <div class="text-gray-800 fw-bold fs-6">Bandingkan visual di browser</div>
                                <span class="text-muted fw-semibold d-block">Buka halaman ini dan dashboard lama bersamaan.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
