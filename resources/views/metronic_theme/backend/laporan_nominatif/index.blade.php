@extends('layouts.metronic.app')
@section('subTitle','Rekap Laporan Nominatif')
@section('page','Rekap Laporan Nominatif')
@section('subPage','Semua Rekap Laporan Nominatif')
@section('menu','Rekap Laporan Nominatif')
@section('breadcrumb','Rekap Laporan Nominatif')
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
@php
    $fmtRp = function ($v) { return 'Rp ' . number_format((float) $v, 0, ',', '.'); };
    $fmtNum = function ($v) { return rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ','); };
    $svc = \App\Services\RemunerasiService::class;
    $pInsentif = $svc::PERSEN_INSENTIF * 100;
    $pGaji     = $svc::PERSEN_GAJI_BLU * 100;
    $faktor    = $svc::FAKTOR_HARGA_POIN;
    $poinStd   = $svc::POIN_STANDAR;
    $cards = [
        ['label' => 'Total Dosen', 'value' => number_format($ringkasan['total_dosen']), 'suffix' => 'dosen',
         'grad' => ['#4776E6', '#8E54E9'], 'icon' => 'ki-profile-user'],
        ['label' => 'Total Remun Dibayarkan', 'value' => $fmtRp($ringkasan['total_remun']), 'suffix' => 'take-home',
         'grad' => ['#11998e', '#38ef7d'], 'icon' => 'ki-wallet'],
        ['label' => 'Total Potongan Pajak', 'value' => $fmtRp($ringkasan['total_pajak']), 'suffix' => 'PPh',
         'grad' => ['#eb3349', '#f45c43'], 'icon' => 'ki-discount'],
        ['label' => 'Rata-rata Remun', 'value' => $fmtRp($ringkasan['rata_remun']), 'suffix' => 'per dosen',
         'grad' => ['#f7971e', '#ffd200'], 'icon' => 'ki-chart-simple'],
    ];
@endphp
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">

        {{-- ===== Kartu ringkasan ===== --}}
        <div class="row g-5 g-xl-8 mb-5 mb-xl-8">
            @foreach ($cards as $card)
                <div class="col-6 col-xl-3">
                    <div class="card card-flush h-100 border-0 stat-card hover-elevate-up"
                         style="background: linear-gradient(135deg, {{ $card['grad'][0] }} 0%, {{ $card['grad'][1] }} 100%);">
                        <div class="card-body p-6 position-relative overflow-hidden">
                            <div class="stat-card-bg-icon">
                                <i class="ki-duotone {{ $card['icon'] }} text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                            </div>
                            <div class="d-flex flex-column position-relative">
                                <span class="text-white fw-semibold fs-7 mb-2" style="opacity:.85;">{{ $card['label'] }}</span>
                                <span class="text-white fw-bolder fs-2 lh-1 mb-1">{{ $card['value'] }}</span>
                                <span class="text-white fw-semibold fs-8" style="opacity:.75;">{{ $card['suffix'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card card-flush">
            <div class="card-header border-0 pt-6 flex-wrap gap-3">
                <div class="card-title">
                    <h3 class="fw-bold text-gray-900 m-0">Rekap Laporan Nominatif</h3>
                    @if ($periode)
                        <span class="badge badge-light-primary ms-3">{{ $periode->nama_periode }}</span>
                    @endif
                </div>
                <div class="card-toolbar">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <a href="{{ route_metronic('laporan_keuangan.cetak', request()->only(['nama','jurusan','golongan'])) }}"
                           target="_blank" class="btn btn-light-primary">
                            <i class="ki-duotone ki-printer fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                            Cetak
                        </a>
                        <a href="{{ route_metronic('laporan_keuangan.exportData', request()->only(['nama','jurusan','golongan'])) }}"
                           class="btn btn-success">
                            <i class="ki-duotone ki-file-down fs-2"><span class="path1"></span><span class="path2"></span></i>
                            Export Excel
                        </a>
                        <a href="{{ route_metronic('laporan_keuangan.exportPdf', request()->only(['nama','jurusan','golongan'])) }}"
                           target="_blank" class="btn btn-danger">
                            <i class="ki-duotone ki-file-down fs-2"><span class="path1"></span><span class="path2"></span></i>
                            Export PDF
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body pt-0 position-relative">
                {{-- ===== Toolbar filter ===== --}}
                <form method="GET" id="pencarian" class="row g-4 mb-6 align-items-end">
                    <div class="col-md-4">
                        <label for="nama" class="form-label fw-semibold">Cari Nama / NIP</label>
                        <div class="position-relative">
                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4 top-50 translate-middle-y"><span class="path1"></span><span class="path2"></span></i>
                            <input type="text" class="form-control form-control-solid ps-12" id="nama" name="nama" placeholder="Nama atau NIP dosen..." value="{{ $nama }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="jurusan" class="form-label fw-semibold">Jurusan</label>
                        <select name="jurusan" id="jurusan" class="form-select form-select-solid" data-control="select2" data-placeholder="Semua Jurusan" data-allow-clear="true">
                            <option value="">Semua Jurusan</option>
                            @foreach ($jurusanList as $j)
                                <option value="{{ $j }}" @selected($jurusan == $j)>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="golongan" class="form-label fw-semibold">Golongan</label>
                        <select name="golongan" id="golongan" class="form-select form-select-solid" data-control="select2" data-placeholder="Semua Golongan" data-allow-clear="true">
                            <option value="">Semua Golongan</option>
                            @foreach ($golonganList as $g)
                                <option value="{{ $g }}" @selected($golongan == $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="ki-duotone ki-magnifier fs-3"><span class="path1"></span><span class="path2"></span></i>
                                Cari
                            </button>
                            <a href="{{ route_metronic('laporan_keuangan') }}" class="btn btn-light-danger" title="Reset filter">
                                <i class="ki-duotone ki-arrows-circle fs-2"><span class="path1"></span><span class="path2"></span></i>
                            </a>
                        </div>
                    </div>
                </form>

                @if ($nominatifs->total() == 0)
                    {{-- ===== Empty state ===== --}}
                    <div class="d-flex flex-column flex-center text-center py-15 w-100">
                        <div class="chart-empty-badge d-flex flex-center mb-5">
                            <i class="ki-duotone ki-file-deleted fs-3x text-primary"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                        <span class="fw-bold text-gray-800 fs-4 mb-1">Data tidak ditemukan</span>
                        <span class="fw-semibold text-gray-500 fs-6" style="max-width: 360px;">
                            Tidak ada data nominatif yang cocok dengan filter. Coba ubah kata kunci pencarian atau reset filter.
                        </span>
                        <a href="{{ route_metronic('laporan_keuangan') }}" class="btn btn-light-primary mt-5">
                            <i class="ki-duotone ki-arrows-circle fs-2"><span class="path1"></span><span class="path2"></span></i>
                            Reset Filter
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-6 gy-4" id="table">
                            <thead>
                                <tr class="text-start text-dark fw-bolder fs-8 text-uppercase gs-0 bg-light-primary">
                                    <th class="ps-4 rounded-start">No</th>
                                    <th>Nama Dosen</th>
                                    <th class="text-center">Jab. Fungsional</th>
                                    <th class="text-center">Jab. DT</th>
                                    <th class="text-center">Grade</th>
                                    <th class="text-end">Gaji BLU</th>
                                    <th class="text-end">Total Insentif</th>
                                    <th class="text-end">Harga Point</th>
                                    <th class="text-center">Total Point</th>
                                    <th class="text-center">Golongan</th>
                                    <th class="text-center">Pajak</th>
                                    <th class="text-end">Potongan Pajak</th>
                                    <th class="text-end">Remun Diterima</th>
                                    <th class="text-end rounded-end pe-4">Remun / Bulan</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700 fw-semibold">
                                @php $subGaji = 0; $subInsentif = 0; $subPajak = 0; $subRemun = 0; $subRemunBulan = 0; @endphp
                                @foreach ($nominatifs as $key => $nominatif)
                                    @php
                                        $d = $nominatif->dosen;
                                        $c = \App\Services\RemunerasiService::hitung($d, $nominatif->total_point);
                                        $subGaji       += $c['gaji_blu'];
                                        $subInsentif   += $c['total_insentif'];
                                        $subPajak      += $c['potongan_pajak'];
                                        $subRemun      += $c['remun_diterima'];
                                        $subRemunBulan += $c['remun_diterima_bulan'];
                                        $pajakClass = $c['pajak_persen'] == 5 ? 'badge-light-success' : ($c['pajak_persen'] == 15 ? 'badge-light-warning' : 'badge-light-danger');
                                    @endphp
                                    <tr class="data-row">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button" class="btn btn-icon btn-sm btn-light-primary btn-toggle-detail" title="Lihat rincian perhitungan">
                                                    <i class="ki-duotone ki-plus fs-6"><span class="path1"></span><span class="path2"></span></i>
                                                </button>
                                                <span>{{ $nominatifs->firstItem() + $key }}</span>
                                            </div>
                                        </td>
                                        <td class="text-gray-900 fw-bold">
                                            {{ $d->nama }}
                                            <span class="d-block text-muted fw-semibold fs-8">{{ $d->nip }}</span>
                                        </td>
                                        <td class="text-center">{{ $c['jabatan_fungsional'] }}</td>
                                        <td class="text-center">{{ $c['jabatan_dt'] }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-light-primary">{{ $c['grade'] ?: '-' }}</span>
                                        </td>
                                        <td class="text-end">{{ $fmtRp($c['gaji_blu']) }}</td>
                                        <td class="text-end">{{ $fmtRp($c['total_insentif']) }}</td>
                                        <td class="text-end">{{ $fmtRp($c['harga_per_poin']) }}</td>
                                        <td class="text-center">{{ rtrim(rtrim(number_format($c['total_point'], 2, ',', '.'), '0'), ',') }}</td>
                                        <td class="text-center"><span class="badge badge-light-info">{{ $c['golongan'] }}</span></td>
                                        <td class="text-center"><span class="badge {{ $pajakClass }}">{{ $c['pajak_persen'] }}%</span></td>
                                        <td class="text-end text-danger">{{ $fmtRp($c['potongan_pajak']) }}</td>
                                        <td class="text-end fw-bolder text-success">{{ $fmtRp($c['remun_diterima']) }}</td>
                                        <td class="text-end pe-4 fw-bold text-primary">{{ $fmtRp($c['remun_diterima_bulan']) }}</td>
                                    </tr>
                                    <tr class="detail-row d-none">
                                        <td colspan="14" class="p-0">
                                            <div class="calc-detail p-6 m-3 rounded">
                                                <div class="d-flex align-items-center mb-5">
                                                    <i class="ki-duotone ki-calculator fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                                    <span class="fw-bold text-gray-900 fs-6">Rincian Perhitungan &mdash; {{ $d->nama }}</span>
                                                    <span class="badge badge-light-primary ms-3">Grade {{ $c['grade'] ?: '-' }}</span>
                                                </div>
                                                <div class="row g-4">
                                                    @php
                                                        $steps = [
                                                            ['n' => 1, 'label' => 'Total Remunerasi', 'formula' => $fmtNum($c['pir']) . ' (PIR) × ' . $fmtNum($c['job_value']) . ' (Job Value)', 'result' => $fmtRp($c['total_remun']), 'color' => '#4776E6'],
                                                            ['n' => 2, 'label' => 'Total Insentif', 'formula' => $pInsentif . '% × ' . $fmtRp($c['total_remun']), 'result' => $fmtRp($c['total_insentif']), 'color' => '#11998e'],
                                                            ['n' => 3, 'label' => 'Gaji BLU', 'formula' => $pGaji . '% × ' . $fmtRp($c['total_remun']), 'result' => $fmtRp($c['gaji_blu']), 'color' => '#2193b0'],
                                                            ['n' => 4, 'label' => 'Harga per Poin', 'formula' => '(' . $fmtRp($c['total_insentif']) . ' × ' . $faktor . ') / ' . $poinStd, 'result' => $fmtRp($c['harga_per_poin']), 'color' => '#f7971e'],
                                                            ['n' => 5, 'label' => 'Total Point', 'formula' => 'Akumulasi poin kinerja', 'result' => $fmtNum($c['total_point']) . ' poin', 'color' => '#654ea3'],
                                                            ['n' => 6, 'label' => 'Remun (bruto)', 'formula' => $fmtRp($c['gaji_blu']) . ' + (' . $fmtNum($c['total_point']) . ' × ' . $fmtRp($c['harga_per_poin']) . ')', 'result' => $fmtRp($c['remun_bruto']), 'color' => '#3699ff'],
                                                            ['n' => 7, 'label' => 'Potongan Pajak', 'formula' => $c['pajak_persen'] . '% × ' . $fmtRp($c['remun_bruto']), 'result' => $fmtRp($c['potongan_pajak']), 'color' => '#eb3349'],
                                                            ['n' => 8, 'label' => 'Remun Diterima', 'formula' => $fmtRp($c['remun_bruto']) . ' − ' . $fmtRp($c['potongan_pajak']), 'result' => $fmtRp($c['remun_diterima']), 'color' => '#1d976c'],
                                                            ['n' => 9, 'label' => 'Remun / Bulan', 'formula' => $fmtRp($c['remun_diterima']) . ' / 6', 'result' => $fmtRp($c['remun_diterima_bulan']), 'color' => '#8E54E9'],
                                                        ];
                                                    @endphp
                                                    @foreach ($steps as $s)
                                                        <div class="col-md-6 col-xl-4">
                                                            <div class="calc-step h-100 p-4 rounded bg-white" style="border-left: 4px solid {{ $s['color'] }};">
                                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                                    <span class="badge" style="background: {{ $s['color'] }}; color:#fff;">{{ $s['n'] }}</span>
                                                                    <span class="fw-bold text-gray-900">{{ $s['label'] }}</span>
                                                                </div>
                                                                <div class="text-gray-600 fs-8 fw-semibold mb-2">{{ $s['formula'] }}</div>
                                                                <div class="fw-bolder fs-5" style="color: {{ $s['color'] }};">{{ $s['result'] }}</div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="fw-bolder text-gray-900 border-top border-gray-300 bg-light-primary">
                                    <td colspan="5" class="ps-4 text-end">Subtotal Halaman Ini</td>
                                    <td class="text-end">{{ $fmtRp($subGaji) }}</td>
                                    <td class="text-end">{{ $fmtRp($subInsentif) }}</td>
                                    <td colspan="4"></td>
                                    <td class="text-end text-danger">{{ $fmtRp($subPajak) }}</td>
                                    <td class="text-end text-success">{{ $fmtRp($subRemun) }}</td>
                                    <td class="text-end pe-4 text-primary">{{ $fmtRp($subRemunBulan) }}</td>
                                </tr>
                                <tr class="fw-bolder text-gray-900">
                                    <td colspan="12" class="ps-4 text-end">Total Semua Data</td>
                                    <td class="text-end text-success fs-6">{{ $fmtRp($ringkasan['total_remun']) }}</td>
                                    <td class="text-end pe-4 text-primary fs-6">{{ $fmtRp($ringkasan['total_remun_bulan']) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-5">
                        <div class="text-muted fw-semibold">
                            Menampilkan {{ $nominatifs->firstItem() }}&ndash;{{ $nominatifs->lastItem() }} dari {{ number_format($nominatifs->total()) }} data
                        </div>
                        <div>
                            {{ $nominatifs->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif

                {{-- ===== Skeleton loading overlay ===== --}}
                <div id="loadingOverlay" class="loading-overlay d-none">
                    <div class="d-flex flex-column flex-center">
                        <span class="spinner-border text-primary" style="width:3rem;height:3rem;"></span>
                        <span class="fw-semibold text-gray-700 mt-4">Memuat data...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .loading-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255,255,255,.72);
        backdrop-filter: blur(2px);
        z-index: 20;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: .625rem;
    }
    [data-bs-theme="dark"] .loading-overlay { background: rgba(21,21,34,.72); }

    .calc-detail {
        background: linear-gradient(135deg, #f8f9ff 0%, #eef2ff 100%);
        border: 1px dashed #c7d2fe;
    }
    [data-bs-theme="dark"] .calc-detail {
        background: rgba(255,255,255,.03);
        border-color: rgba(255,255,255,.12);
    }
    .calc-step {
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .calc-step:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,.10); }
    [data-bs-theme="dark"] .calc-step { background: #1e1e2d !important; }
    tr.detail-row > td { background: transparent; }
</style>
@endpush

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script>
        // Toggle baris rincian perhitungan per dosen
        $(document).on('click', '.btn-toggle-detail', function () {
            var $btn = $(this);
            var $detail = $btn.closest('tr.data-row').next('tr.detail-row');
            $detail.toggleClass('d-none');
            var opened = !$detail.hasClass('d-none');
            $btn.toggleClass('btn-light-primary', !opened).toggleClass('btn-primary', opened);
            $btn.find('i').toggleClass('ki-plus', !opened).toggleClass('ki-minus', opened);
        });

        // Skeleton loading saat submit pencarian / ganti filter
        function showLoading() {
            $('#loadingOverlay').removeClass('d-none');
        }
        $('#pencarian').on('submit', showLoading);
        $('#jurusan, #golongan').on('change', function () {
            showLoading();
            $('#pencarian').submit();
        });
    </script>
@endpush
