@extends('layouts.metronic.app')

@section('title', 'Dashboard')
@section('menu', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">

        {{-- ===== Hero / Welcome banner ===== --}}
        <div class="card mb-5 mb-xl-10 border-0 overflow-hidden">
            <div class="card-body p-0">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between p-8 p-lg-10"
                     style="background: linear-gradient(112deg, #1b2559 0%, #2f3b8c 55%, #3c8dbc 100%);">
                    <div class="d-flex flex-column text-white mb-5 mb-md-0">
                        <span class="badge badge-light-warning w-fit-content mb-3 fs-8 fw-bold text-uppercase">Portal Remunerasi</span>
                        <h1 class="text-white fw-bolder fs-2x mb-2">
                            Selamat Datang,
                            {{ $_SESSION['data']['namatitle'] ?? (Auth::user()->nama_user ?? 'Administrator') }}
                        </h1>
                        <span class="text-white-75 fs-5 fw-semibold" style="max-width:640px;">
                            Dashboard Administrator Sistem Informasi Remunerasi &mdash; Politeknik Kesehatan Kementerian Kesehatan Bengkulu.
                        </span>
                        <div class="mt-6">
                            @if (empty($periodeAktif))
                                <span class="badge badge-danger fs-7 fw-bold px-4 py-3">
                                    <i class="ki-duotone ki-cross-circle fs-5 text-white me-2"><span class="path1"></span><span class="path2"></span></i>
                                    Tidak ada periode aktif
                                </span>
                            @else
                                <span class="badge badge-success fs-7 fw-bold px-4 py-3">
                                    <i class="ki-duotone ki-check-circle fs-5 text-white me-2"><span class="path1"></span><span class="path2"></span></i>
                                    Periode Aktif: {{ $periodeAktif->nama_periode }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="d-none d-lg-flex align-items-center justify-content-center">
                        <div class="symbol symbol-125px">
                            <span class="symbol-label" style="background: rgba(255,255,255,0.12);">
                                <i class="ki-duotone ki-chart-simple fs-4x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Stat cards ===== --}}
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            @php
                $totalDosen = $jumlahDosen + ($jumlahDosenNonaktif ?? 0);
                $persenAktif = $totalDosen > 0 ? round($jumlahDosen / $totalDosen * 100) : 0;
                // Nilai pembanding terbesar untuk normalisasi progress bar antar-entitas.
                $maxStat = max(1, $jumlahDosen, $jumlahRubrik, $jumlahJurusan, $jumlahJabatanDt, $jumlahJabatanDs, $jumlahVerifikator);
                $rel = function ($v) use ($maxStat) { return (int) round(min(100, $v / $maxStat * 100)); };
                $stats = [
                    ['label' => 'Dosen Aktif', 'value' => $jumlahDosen, 'grad' => ['#4776E6', '#8E54E9'], 'icon' => 'ki-profile-user',
                     'trend' => ($jumlahDosenNonaktif ?? 0) . ' nonaktif', 'trend_icon' => 'ki-arrow-up',
                     'progress' => $persenAktif, 'progress_label' => $persenAktif . '% aktif'],
                    ['label' => 'Rubrik Kinerja', 'value' => $jumlahRubrik, 'grad' => ['#f857a6', '#ff5858'], 'icon' => 'ki-document',
                     'trend' => 'Total rubrik terinput', 'trend_icon' => 'ki-abstract-26',
                     'progress' => $rel($jumlahRubrik), 'progress_label' => $rel($jumlahRubrik) . '% dari terbanyak'],
                    ['label' => 'Jurusan', 'value' => $jumlahJurusan, 'grad' => ['#f7971e', '#ffd200'], 'icon' => 'ki-category',
                     'trend' => 'Unit akademik', 'trend_icon' => 'ki-office-bag',
                     'progress' => $rel($jumlahJurusan), 'progress_label' => $rel($jumlahJurusan) . '% dari terbanyak'],
                    ['label' => 'Jabatan DT', 'value' => $jumlahJabatanDt, 'grad' => ['#11998e', '#38ef7d'], 'icon' => 'ki-briefcase',
                     'trend' => 'Jabatan tambahan', 'trend_icon' => 'ki-briefcase',
                     'progress' => $rel($jumlahJabatanDt), 'progress_label' => $rel($jumlahJabatanDt) . '% dari terbanyak'],
                    ['label' => 'Jabatan DS', 'value' => $jumlahJabatanDs, 'grad' => ['#2193b0', '#6dd5ed'], 'icon' => 'ki-abstract-26',
                     'trend' => 'Jabatan fungsional', 'trend_icon' => 'ki-chart-line',
                     'progress' => $rel($jumlahJabatanDs), 'progress_label' => $rel($jumlahJabatanDs) . '% dari terbanyak'],
                    ['label' => 'Pesan Belum Dibaca', 'value' => $jumlahPesanBelumDibaca, 'grad' => ['#eb3349', '#f45c43'], 'icon' => 'ki-notification-status',
                     'trend' => ($jumlahPesanBelumDibaca > 0 ? 'Perlu ditinjau' : 'Semua terbaca'), 'trend_icon' => ($jumlahPesanBelumDibaca > 0 ? 'ki-time' : 'ki-check-circle'),
                     'progress' => ($jumlahPesanBelumDibaca > 0 ? 100 : 0), 'progress_label' => ($jumlahPesanBelumDibaca > 0 ? 'Menunggu dibaca' : 'Kotak masuk bersih')],
                    ['label' => 'Verifikator', 'value' => $jumlahVerifikator, 'grad' => ['#654ea3', '#eaafc8'], 'icon' => 'ki-user-tick',
                     'trend' => 'Petugas verifikasi', 'trend_icon' => 'ki-shield-tick',
                     'progress' => $rel($jumlahVerifikator), 'progress_label' => $rel($jumlahVerifikator) . '% dari terbanyak'],
                    ['label' => 'User Role', 'value' => $jumlahUserRole, 'grad' => ['#1d976c', '#93f9b9'], 'icon' => 'ki-security-user',
                     'trend' => 'Level akses', 'trend_icon' => 'ki-security-user',
                     'progress' => 100, 'progress_label' => 'Semua level aktif'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div class="col-6 col-md-4 col-xl-3">
                    <div class="card card-flush h-100 border-0 stat-card hover-elevate-up"
                         style="background: linear-gradient(135deg, {{ $stat['grad'][0] }} 0%, {{ $stat['grad'][1] }} 100%);">
                        <div class="card-body p-6 position-relative overflow-hidden">
                            <i class="ki-duotone {{ $stat['icon'] }} stat-card-bg-icon"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                            <div class="d-flex align-items-start justify-content-between position-relative">
                                <div>
                                    <div class="fs-2hx fw-bolder text-white lh-1 mb-2 counter" data-target="{{ $stat['value'] }}">{{ number_format($stat['value']) }}</div>
                                    <div class="fs-8 fw-bold text-white text-uppercase" style="letter-spacing:.5px; opacity:.9;">{{ $stat['label'] }}</div>
                                </div>
                                <div class="symbol symbol-45px">
                                    <span class="symbol-label" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(4px);">
                                        <i class="ki-duotone {{ $stat['icon'] }} fs-2x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                    </span>
                                </div>
                            </div>
                            <div class="position-relative mt-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge fw-bold fs-8 px-2 py-1 d-inline-flex align-items-center" style="background: rgba(255,255,255,.22); color:#fff;">
                                        <i class="ki-duotone {{ $stat['trend_icon'] }} fs-7 text-white me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                        {{ $stat['trend'] }}
                                    </span>
                                    <span class="text-white fw-bold fs-8" style="opacity:.9;">{{ $stat['progress'] }}%</span>
                                </div>
                                <div class="stat-progress">
                                    <div class="stat-progress-bar" style="width: 0;" data-width="{{ $stat['progress'] }}"></div>
                                </div>
                                <div class="text-white fw-semibold fs-9 mt-2" style="opacity:.8;">{{ $stat['progress_label'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ===== Charts row 1: Area jurusan + Donut gender ===== --}}
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            <div class="col-xl-8">
                <div class="card card-flush h-100 border-0 shadow-sm">
                    <div class="card-header pt-7">
                        <div class="card-title flex-column">
                            <h3 class="fw-bold text-gray-900 m-0">Distribusi Dosen per Jurusan</h3>
                            <span class="text-gray-500 fs-7 mt-1">Sebaran dosen aktif pada setiap jurusan</span>
                        </div>
                        <div class="card-toolbar">
                            <span class="badge badge-light-primary fs-7 fw-bold">Total {{ number_format($jurusanData->sum()) }} dosen</span>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        @if($jurusanData->sum() > 0)
                            <div id="chart_area_jurusan" style="min-height: 350px;"></div>
                        @else
                            @include('backend.partials.chart-empty', ['icon' => 'ki-chart-line-star', 'title' => 'Belum ada data dosen', 'desc' => 'Data distribusi dosen per jurusan akan muncul di sini setelah data dosen tersedia.'])
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card card-flush h-100 border-0 shadow-sm">
                    <div class="card-header pt-7">
                        <div class="card-title flex-column">
                            <h3 class="fw-bold text-gray-900 m-0">Komposisi Gender</h3>
                            <span class="text-gray-500 fs-7 mt-1">Dosen aktif menurut jenis kelamin</span>
                        </div>
                    </div>
                    <div class="card-body pt-5 d-flex flex-center">
                        @if($genderData->sum() > 0)
                            <div id="chart_donut_gender" style="min-height: 330px; width:100%;"></div>
                        @else
                            @include('backend.partials.chart-empty', ['icon' => 'ki-people', 'title' => 'Belum ada data', 'desc' => 'Komposisi gender dosen belum dapat ditampilkan.'])
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Charts row 2: Horizontal bar summary ===== --}}
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            <div class="col-12">
                <div class="card card-flush border-0 shadow-sm">
                    <div class="card-header pt-7">
                        <div class="card-title flex-column">
                            <h3 class="fw-bold text-gray-900 m-0">Ringkasan Data Master</h3>
                            <span class="text-gray-500 fs-7 mt-1">Perbandingan jumlah entitas utama pada aplikasi</span>
                        </div>
                    </div>
                    <div class="card-body pt-5">
                        @if(array_sum($masterSummary['data']) > 0)
                            <div id="chart_bar_summary" style="min-height: 360px;"></div>
                        @else
                            @include('backend.partials.chart-empty', ['icon' => 'ki-chart-simple', 'title' => 'Belum ada data master', 'desc' => 'Ringkasan entitas utama akan tampil setelah data master terisi.'])
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Rumus & Parameter Perhitungan Remunerasi ===== --}}
        @php
            $svc = \App\Services\RemunerasiService::class;
            $pInsentif = $svc::PERSEN_INSENTIF * 100;
            $pGaji     = $svc::PERSEN_GAJI_BLU * 100;
            $faktor    = $svc::FAKTOR_HARGA_POIN;
            $poinStd   = $svc::POIN_STANDAR;

            $langkah = [
                ['no' => 1, 'label' => 'Total Remunerasi', 'rumus' => 'PIR × Job Value', 'icon' => 'ki-dollar', 'color' => '#4776E6'],
                ['no' => 2, 'label' => 'Total Insentif',  'rumus' => $pInsentif . '% × Total Remunerasi', 'icon' => 'ki-chart-line-up', 'color' => '#11998e'],
                ['no' => 3, 'label' => 'Gaji BLU',        'rumus' => $pGaji . '% × Total Remunerasi', 'icon' => 'ki-bank', 'color' => '#2193b0'],
                ['no' => 4, 'label' => 'Harga per Poin',  'rumus' => '(Total Insentif × ' . $faktor . ') / ' . $poinStd, 'icon' => 'ki-price-tag', 'color' => '#f7971e'],
                ['no' => 5, 'label' => 'Remun (bruto)',   'rumus' => 'Gaji BLU + (Total Point × Harga per Poin)', 'icon' => 'ki-calculator', 'color' => '#654ea3'],
                ['no' => 6, 'label' => 'Remun Diterima',  'rumus' => 'Remun bruto − Pajak', 'icon' => 'ki-wallet', 'color' => '#1d976c'],
                ['no' => 7, 'label' => 'Remun / Bulan',   'rumus' => 'Remun Diterima / 6', 'icon' => 'ki-calendar', 'color' => '#eb3349'],
            ];

            $properti = [
                ['nama' => 'PIR', 'ket' => 'Poin Indeks Rupiah, ditetapkan per grade jabatan.', 'sumber' => 'Data Jabatan', 'nilai' => 'Input per grade'],
                ['nama' => 'Job Value', 'ket' => 'Nilai bobot jabatan per grade.', 'sumber' => 'Data Jabatan', 'nilai' => 'Input per grade'],
                ['nama' => 'Total Point', 'ket' => 'Akumulasi poin kinerja dosen dari seluruh rubrik pada periode aktif.', 'sumber' => 'Generate Point', 'nilai' => 'Otomatis'],
                ['nama' => 'Golongan', 'ket' => 'Golongan kepangkatan aktif dosen, menentukan tarif pajak.', 'sumber' => 'Data Dosen', 'nilai' => 'Gol. III → 5%, Gol. IV → 15%'],
                ['nama' => 'Total Remunerasi', 'ket' => 'Nilai remunerasi dasar per grade.', 'sumber' => 'Perhitungan', 'nilai' => 'PIR × Job Value'],
                ['nama' => 'Total Insentif', 'ket' => 'Porsi insentif dari total remunerasi.', 'sumber' => 'Perhitungan', 'nilai' => $pInsentif . '% × Total Remunerasi'],
                ['nama' => 'Gaji BLU', 'ket' => 'Porsi gaji BLU dari total remunerasi.', 'sumber' => 'Perhitungan', 'nilai' => $pGaji . '% × Total Remunerasi'],
                ['nama' => 'Harga per Poin', 'ket' => 'Nilai rupiah untuk setiap 1 poin kinerja.', 'sumber' => 'Perhitungan', 'nilai' => '(Total Insentif × ' . $faktor . ') / ' . $poinStd],
                ['nama' => 'Remun (bruto)', 'ket' => 'Remunerasi sebelum pajak, mengikuti jumlah poin dosen.', 'sumber' => 'Perhitungan', 'nilai' => 'Gaji BLU + (Total Point × Harga per Poin)'],
                ['nama' => 'Potongan Pajak', 'ket' => 'PPh dipotong sesuai golongan.', 'sumber' => 'Perhitungan', 'nilai' => 'Pajak% × Remun bruto'],
                ['nama' => 'Remun Diterima', 'ket' => 'Remunerasi bersih yang diterima (take-home).', 'sumber' => 'Perhitungan', 'nilai' => 'Remun bruto − Potongan Pajak'],
                ['nama' => 'Remun / Bulan', 'ket' => 'Remun diterima dibagi rata 6 bulan.', 'sumber' => 'Perhitungan', 'nilai' => 'Remun Diterima / 6'],
            ];
        @endphp
        <div class="card card-flush border-0 shadow-sm mb-5 mb-xl-10">
            <div class="card-header pt-7">
                <div class="card-title flex-column">
                    <h3 class="fw-bold text-gray-900 m-0">Rumus &amp; Parameter Perhitungan Remunerasi</h3>
                    <span class="text-gray-500 fs-7 mt-1">Rincian setiap properti yang dipakai untuk menghitung remunerasi dosen</span>
                </div>
            </div>
            <div class="card-body pt-5">
                {{-- Alur rumus --}}
                <div class="d-flex flex-wrap align-items-stretch gap-3 mb-8">
                    @foreach ($langkah as $i => $l)
                        <div class="d-flex align-items-center gap-3">
                            <div class="rumus-step d-flex flex-column p-4 rounded" style="border-left: 4px solid {{ $l['color'] }}; background: {{ $l['color'] }}0f; min-width: 210px;">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge" style="background: {{ $l['color'] }}; color:#fff;">{{ $l['no'] }}</span>
                                    <i class="ki-duotone {{ $l['icon'] }} fs-3" style="color: {{ $l['color'] }};"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    <span class="fw-bold text-gray-900">{{ $l['label'] }}</span>
                                </div>
                                <span class="text-gray-600 fs-8 fw-semibold">{{ $l['rumus'] }}</span>
                            </div>
                            @if (! $loop->last)
                                <i class="ki-duotone ki-arrow-right fs-2 text-gray-400 d-none d-xl-inline"><span class="path1"></span><span class="path2"></span></i>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Tabel rincian properti --}}
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-3 mb-0">
                        <thead>
                            <tr class="text-start text-dark fw-bolder fs-7 text-uppercase gs-0 bg-light-primary">
                                <th class="ps-4 rounded-start" style="width:180px;">Properti</th>
                                <th>Keterangan</th>
                                <th style="width:150px;">Sumber</th>
                                <th class="rounded-end" style="width:320px;">Rumus / Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 fw-semibold">
                            @foreach ($properti as $p)
                                <tr>
                                    <td class="ps-4 text-gray-900 fw-bold">{{ $p['nama'] }}</td>
                                    <td>{{ $p['ket'] }}</td>
                                    <td>
                                        @php
                                            $sc = $p['sumber'] === 'Perhitungan' ? 'badge-light-info' : ($p['sumber'] === 'Data Jabatan' ? 'badge-light-primary' : ($p['sumber'] === 'Generate Point' ? 'badge-light-success' : 'badge-light-warning'));
                                        @endphp
                                        <span class="badge {{ $sc }}">{{ $p['sumber'] }}</span>
                                    </td>
                                    <td><code class="fs-7">{{ $p['nilai'] }}</code></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-5 mt-6">
                    <i class="ki-duotone ki-information-5 fs-2tx text-primary me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                    <div class="fw-semibold">
                        <div class="fs-6 text-gray-900 fw-bold mb-1">Catatan</div>
                        <div class="fs-7 text-gray-700">
                            <strong>PIR</strong> &amp; <strong>Job Value</strong> diatur per grade di menu Data Jabatan (grade tertinggi antara Jabatan Fungsional &amp; Jabatan Tambahan yang dipakai).
                            <strong>Harga per Poin</strong> dan <strong>Gaji BLU</strong> otomatis dihitung ulang saat menyimpan PIR.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Informasi Aplikasi ===== --}}
        <div class="card card-flush border-0 shadow-sm">
            <div class="card-header pt-7">
                <div class="card-title">
                    <h3 class="fw-bold text-gray-900 m-0">Informasi Aplikasi</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                @if (empty($periodeAktif))
                    <div class="alert alert-danger d-flex align-items-center p-5">
                        <i class="ki-duotone ki-shield-cross fs-2hx text-danger me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-danger text-uppercase">Mohon Perhatian</h4>
                            <span>Saat ini tidak ada periode remunerasi yang aktif, semua rubrik dosen dinonaktifkan dan dosen tidak dapat menginputkan rubrik kinerja ke aplikasi.</span>
                        </div>
                    </div>
                @else
                    <div class="alert alert-success d-flex align-items-center p-5">
                        <i class="ki-duotone ki-shield-tick fs-2hx text-success me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-success text-uppercase">{{ $periodeAktif->nama_periode }}</h4>
                            <span>Saat ini adalah {{ $periodeAktif->nama_periode }}.</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    .hover-elevate-up { transition: transform .25s cubic-bezier(.4,0,.2,1), box-shadow .25s ease; }
    .hover-elevate-up:hover { transform: translateY(-6px); }
    .w-fit-content { width: fit-content; }
    .text-white-75 { color: rgba(255,255,255,.75) !important; }
    .stat-card { box-shadow: 0 8px 20px rgba(0,0,0,.12); border-radius: 1rem; }
    .stat-card:hover { box-shadow: 0 14px 30px rgba(0,0,0,.22) !important; }
    .stat-card-bg-icon {
        position: absolute; right: -12px; bottom: -18px; font-size: 7rem;
        color: rgba(255,255,255,.14); line-height: 1; pointer-events: none;
    }
    .stat-card-bg-icon i, .stat-card-bg-icon [class^="path"] { color: inherit; }
    .stat-progress {
        height: 6px; width: 100%;
        background: rgba(255,255,255,.25);
        border-radius: 100px; overflow: hidden;
    }
    .stat-progress-bar {
        height: 100%;
        background: rgba(255,255,255,.95);
        border-radius: 100px;
        box-shadow: 0 0 8px rgba(255,255,255,.5);
        transition: width 1.1s cubic-bezier(.25,.8,.25,1);
    }
    .fs-9 { font-size: .7rem; }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Animasi isi progress bar kartu.
        requestAnimationFrame(function () {
            setTimeout(function () {
                document.querySelectorAll('.stat-progress-bar').forEach(function (bar) {
                    bar.style.width = (bar.getAttribute('data-width') || 0) + '%';
                });
            }, 150);
        });

        // Animasi hitung naik untuk angka statistik.
        document.querySelectorAll('.counter').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-target'), 10) || 0;
            if (target <= 0) { el.textContent = '0'; return; }
            var start = null, duration = 1100;
            var step = function (ts) {
                if (!start) start = ts;
                var p = Math.min((ts - start) / duration, 1);
                var eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(eased * target).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(step);
                else el.textContent = target.toLocaleString('id-ID');
            };
            requestAnimationFrame(step);
        });

        if (typeof ApexCharts === 'undefined') { return; }

        var css = function (name, fallback) {
            var v = getComputedStyle(document.documentElement).getPropertyValue(name);
            return (v && v.trim()) ? v.trim() : fallback;
        };
        var gray300 = css('--bs-gray-300', '#e4e6ef');
        var gray500 = css('--bs-gray-500', '#a1a5b7');
        var gray800 = css('--bs-gray-800', '#3f4254');
        var fontFamily = 'inherit';
        var palette = ['#4776E6', '#f857a6', '#f7971e', '#11998e', '#2193b0', '#654ea3', '#eb3349', '#1d976c'];

        // ===== Area: distribusi dosen per jurusan (gradient smooth) =====
        @if($jurusanData->sum() > 0)
        var areaEl = document.querySelector('#chart_area_jurusan');
        if (areaEl) {
            new ApexCharts(areaEl, {
                series: [{ name: 'Jumlah Dosen', data: @json($jurusanData) }],
                chart: {
                    type: 'area', height: 350, fontFamily: fontFamily,
                    toolbar: { show: false }, zoom: { enabled: false },
                    dropShadow: { enabled: true, top: 8, left: 0, blur: 6, color: '#4776E6', opacity: 0.15 }
                },
                colors: ['#4776E6'],
                stroke: { curve: 'smooth', width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.05, stops: [0, 90, 100],
                                colorStops: [{ offset: 0, color: '#8E54E9', opacity: 0.55 }, { offset: 100, color: '#4776E6', opacity: 0.03 }] }
                },
                markers: { size: 5, colors: ['#fff'], strokeColors: '#4776E6', strokeWidth: 3, hover: { size: 8 } },
                dataLabels: { enabled: true, style: { colors: ['#4776E6'], fontWeight: 700 }, background: { enabled: true, borderRadius: 4, foreColor: '#4776E6', borderWidth: 0, opacity: 0.9 } },
                xaxis: {
                    categories: @json($jurusanLabels),
                    axisBorder: { show: false }, axisTicks: { show: false },
                    labels: { style: { colors: gray500, fontWeight: 600, fontSize: '12px' }, rotate: -15, hideOverlappingLabels: true }
                },
                yaxis: { labels: { style: { colors: gray500 } } },
                grid: { borderColor: gray300, strokeDashArray: 4, xaxis: { lines: { show: false } } },
                tooltip: { theme: 'dark', y: { formatter: function (v) { return v + ' dosen'; } } }
            }).render();
        }
        @endif

        // ===== Donut: komposisi gender =====
        @if($genderData->sum() > 0)
        var donutEl = document.querySelector('#chart_donut_gender');
        if (donutEl) {
            new ApexCharts(donutEl, {
                series: @json($genderData),
                chart: { type: 'donut', height: 330, fontFamily: fontFamily },
                labels: @json($genderLabels),
                colors: ['#4776E6', '#f857a6', '#f7971e', '#11998e'],
                fill: { type: 'gradient', gradient: { shade: 'light', type: 'diagonal2', shadeIntensity: 0.4, opacityFrom: 1, opacityTo: 0.9 } },
                stroke: { width: 3, colors: ['#fff'] },
                legend: { position: 'bottom', fontWeight: 600, markers: { radius: 12 }, itemMargin: { horizontal: 8, vertical: 4 } },
                plotOptions: {
                    pie: { donut: { size: '68%', labels: {
                        show: true,
                        name: { fontSize: '14px', color: gray500 },
                        value: { fontSize: '26px', fontWeight: 700, color: gray800 },
                        total: { show: true, label: 'Total Dosen', fontWeight: 600, color: gray500,
                                 formatter: function (w) { return w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0); } }
                    } } }
                },
                dataLabels: { enabled: true, formatter: function (val) { return Math.round(val) + '%'; }, dropShadow: { enabled: false }, style: { fontWeight: 700 } },
                tooltip: { theme: 'dark', y: { formatter: function (v) { return v + ' dosen'; } } }
            }).render();
        }
        @endif

        // ===== Horizontal bar: ringkasan data master =====
        var barEl = document.querySelector('#chart_bar_summary');
        if (barEl) {
            new ApexCharts(barEl, {
                series: [{ name: 'Jumlah', data: @json($masterSummary['data']) }],
                chart: { type: 'bar', height: 360, fontFamily: fontFamily, toolbar: { show: false } },
                plotOptions: { bar: { horizontal: true, distributed: true, borderRadius: 8, borderRadiusApplication: 'end', barHeight: '55%', dataLabels: { position: 'top' } } },
                colors: palette,
                fill: { type: 'gradient', gradient: { shade: 'dark', type: 'horizontal', shadeIntensity: 0.25, gradientToColors: ['#8E54E9', '#ff5858', '#ffd200', '#38ef7d', '#6dd5ed', '#eaafc8'], inverseColors: false, opacityFrom: 1, opacityTo: 1, stops: [0, 100] } },
                legend: { show: false },
                dataLabels: { enabled: true, textAnchor: 'start', offsetX: 6, style: { colors: ['#fff'], fontWeight: 700 }, formatter: function (val) { return val; } },
                xaxis: { categories: @json($masterSummary['labels']), labels: { style: { colors: gray500, fontWeight: 600 } }, axisBorder: { show: false }, axisTicks: { show: false } },
                yaxis: { labels: { style: { colors: gray800, fontWeight: 600, fontSize: '13px' } } },
                grid: { borderColor: gray300, strokeDashArray: 4, yaxis: { lines: { show: false } } },
                tooltip: { theme: 'dark' }
            }).render();
        }
    });
</script>
@endpush
