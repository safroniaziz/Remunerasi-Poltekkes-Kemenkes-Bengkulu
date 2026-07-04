@extends('layouts.metronic.app')
@section('title','Generate Point Rubrik')
@section('menu','Generate Point Rubrik')
@section('breadcrumb','Generate Point Rubrik')

@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection

@include('layouts.metronic.partials.datatables-assets')

@php
    $tolerance = 0.01;
    $totalRubrik = count($dataRubriks);
    $sudahDiperbarui = 0;
    $belumDiperbarui = 0;
    $totalPointTerkumpul = 0;
    foreach ($dataRubriks as $r) {
        $diff = abs(floatval($r->status_total_point) - floatval($r->total_point));
        if ($diff > $tolerance) { $belumDiperbarui++; } else { $sudahDiperbarui++; }
        $totalPointTerkumpul += floatval($r->total_point);
    }
    $persenSelesai = $totalRubrik > 0 ? round($sudahDiperbarui / $totalRubrik * 100) : 0;
@endphp

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">

        @if (!count($dataRubriks) > 0)
            {{-- ===== State: SEBELUM GENERATE ===== --}}
            <div class="card card-flush border-0 shadow-sm overflow-hidden">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-lg-5 d-flex flex-column justify-content-center p-10 text-white position-relative"
                             style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 55%, #1e3a8a 100%);">
                            <div class="position-relative">
                                <span class="badge badge-light text-primary fw-bold mb-4 fs-8 text-uppercase">Periode {{ $periode->nama_periode ?? '-' }}</span>
                                <h1 class="text-white fw-bolder fs-2x mb-4">Generate Point Rubrik</h1>
                                <p class="text-white fs-5 mb-0" style="opacity:.9;">
                                    Proses ini merekapitulasi seluruh point rubrik yang sudah terverifikasi menjadi rekap per rubrik, per dosen, dan per jurusan pada periode aktif.
                                </p>
                            </div>
                            <i class="ki-duotone ki-abstract-26 position-absolute" style="right:-20px; bottom:-20px; font-size:11rem; opacity:.12;"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                        <div class="col-lg-7 p-10">
                            <h3 class="fw-bold text-gray-900 mb-6">Yang akan dilakukan saat generate</h3>
                            <div class="d-flex flex-column gap-5 mb-9">
                                @foreach ([
                                    ['ki-abstract-26', 'primary', 'Rekap per Rubrik', 'Menghitung total point tiap rubrik dari data yang sudah diverifikasi dan bukan BKD.'],
                                    ['ki-profile-user', 'success', 'Rekap per Dosen', 'Menjumlahkan perolehan point setiap dosen di seluruh rubrik.'],
                                    ['ki-chart-simple', 'warning', 'Riwayat Point', 'Menyimpan rincian point per dosen per rubrik sebagai riwayat periode ini.'],
                                ] as $step)
                                    <div class="d-flex align-items-start">
                                        <span class="symbol symbol-45px me-4">
                                            <span class="symbol-label bg-light-{{ $step[1] }}">
                                                <i class="ki-duotone {{ $step[0] }} fs-2 text-{{ $step[1] }}"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                            </span>
                                        </span>
                                        <div>
                                            <div class="fw-bold text-gray-900 fs-6">{{ $step[2] }}</div>
                                            <div class="text-gray-600 fs-7">{{ $step[3] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed p-5 mb-8">
                                <i class="ki-duotone ki-information-5 fs-2x text-warning me-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                <div class="text-gray-700 fs-7">Pastikan seluruh isian rubrik dosen sudah diverifikasi sebelum menjalankan proses ini agar hasil rekap akurat.</div>
                            </div>

                            <button type="button" class="btn btn-primary btn-lg w-100 w-md-auto" id="btnGenerate"
                                    onclick="confirmGenerate(this)"
                                    data-url="{{ route_metronic('generate_point_rubrik.generate') }}">
                                <i class="ki-duotone ki-arrows-circle fs-2"><span class="path1"></span><span class="path2"></span></i>
                                Mulai Generate Point Rubrik
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- ===== State: SESUDAH GENERATE ===== --}}
            <div class="row g-5 g-xl-8 mb-5 mb-xl-8">
                @php
                    $cards = [
                        ['label' => 'Total Rubrik', 'value' => $totalRubrik, 'grad' => ['#4776E6','#8E54E9'], 'icon' => 'ki-abstract-26'],
                        ['label' => 'Sudah Diperbarui', 'value' => $sudahDiperbarui, 'grad' => ['#11998e','#38ef7d'], 'icon' => 'ki-check-circle'],
                        ['label' => 'Belum Diperbarui', 'value' => $belumDiperbarui, 'grad' => ['#eb3349','#f45c43'], 'icon' => 'ki-time'],
                        ['label' => 'Total Point', 'value' => $totalPointTerkumpul, 'grad' => ['#f7971e','#ffd200'], 'icon' => 'ki-chart-simple'],
                    ];
                @endphp
                @foreach ($cards as $c)
                    <div class="col-6 col-xl-3">
                        <div class="card card-flush h-100 border-0 gpr-stat" style="background: linear-gradient(135deg, {{ $c['grad'][0] }}, {{ $c['grad'][1] }});">
                            <div class="card-body d-flex align-items-center justify-content-between p-6 position-relative overflow-hidden">
                                <i class="ki-duotone {{ $c['icon'] }} position-absolute" style="right:-10px; bottom:-14px; font-size:5.5rem; color:rgba(255,255,255,.14);"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                <div class="position-relative">
                                    <div class="fs-2hx fw-bolder text-white lh-1 mb-2">{{ $c['label'] === 'Total Point' ? number_format($c['value'], 0, ',', '.') : number_format($c['value']) }}</div>
                                    <div class="fs-8 fw-bold text-white text-uppercase" style="letter-spacing:.5px; opacity:.9;">{{ $c['label'] }}</div>
                                </div>
                                <span class="symbol symbol-45px position-relative">
                                    <span class="symbol-label" style="background: rgba(255,255,255,.2);">
                                        <i class="ki-duotone {{ $c['icon'] }} fs-2x text-white"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card card-flush border-0 shadow-sm">
                <div class="card-header border-0 pt-6 flex-wrap gap-3">
                    <div class="card-title flex-column">
                        <h3 class="fw-bold text-gray-900 m-0">Rekapitulasi Point per Rubrik</h3>
                        <span class="text-gray-500 fs-7 mt-1">{{ $sudahDiperbarui }} dari {{ $totalRubrik }} rubrik sudah diperbarui ({{ $persenSelesai }}%)</span>
                    </div>
                    <div class="card-toolbar">
                        <div class="d-flex align-items-center position-relative">
                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4"><span class="path1"></span><span class="path2"></span></i>
                            <input type="text" id="searchTable" class="form-control form-control-solid w-250px ps-12" placeholder="Cari rubrik..." />
                        </div>
                    </div>
                </div>
                <div class="card-body pt-2">
                    @if ($belumDiperbarui > 0)
                        <div class="notice d-flex bg-light-danger rounded border-danger border border-dashed p-4 mb-5">
                            <i class="ki-duotone ki-information-5 fs-2x text-danger me-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                            <div class="text-gray-700 fs-7 d-flex align-items-center">Ada <span class="fw-bold mx-1">{{ $belumDiperbarui }}</span> rubrik yang datanya berubah dan perlu diperbarui (baris ditandai merah).</div>
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0" id="table">
                            <thead>
                                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                    <th class="ps-4" style="width:60px;">No</th>
                                    <th>Nama Rubrik</th>
                                    <th>Periode</th>
                                    <th class="text-center">Total Point</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                    <th class="text-center pe-4">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700 fw-semibold">
                                @foreach ($dataRubriks as $index => $dataRubrik)
                                    @php
                                        $statusPoint = floatval($dataRubrik->status_total_point);
                                        $dataPoint = floatval($dataRubrik->total_point);
                                        $perluUpdate = abs($statusPoint - $dataPoint) > $tolerance;
                                    @endphp
                                    <tr @if ($perluUpdate) class="bg-light-danger" @endif>
                                        <td class="ps-4">{{ $index + 1 }}</td>
                                        <td class="text-gray-900 fw-bold">{{ $dataRubrik->nama_rubrik }}</td>
                                        <td>{{ $dataRubrik->periode->nama_periode }}</td>
                                        <td class="text-center fw-bolder text-gray-900">{{ number_format($dataRubrik->total_point, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @if ($perluUpdate)
                                                <span class="badge badge-light-danger fw-bold">
                                                    <i class="ki-duotone ki-cross-circle fs-6 me-1"><span class="path1"></span><span class="path2"></span></i>Belum Diperbarui
                                                </span>
                                            @else
                                                <span class="badge badge-light-success fw-bold">
                                                    <i class="ki-duotone ki-check-circle fs-6 me-1"><span class="path1"></span><span class="path2"></span></i>Sudah Diperbarui
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($perluUpdate)
                                                <button type="button" class="btn btn-sm btn-light-primary btn-perbarui"
                                                        onclick="confirmPerbarui(this)"
                                                        data-url="{{ route_metronic('generate_point_per_rubrik', [$dataRubrik->kode_rubrik]) }}"
                                                        data-nama="{{ $dataRubrik->nama_rubrik }}">
                                                    <i class="ki-duotone ki-arrows-circle fs-5"><span class="path1"></span><span class="path2"></span></i>Perbarui
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-light-secondary" disabled>
                                                    <i class="ki-duotone ki-check fs-5"></i>Terbaru
                                                </button>
                                            @endif
                                        </td>
                                        <td class="text-center pe-4">
                                            @if ($perluUpdate)
                                                <button type="button" class="btn btn-sm btn-light-info" disabled>
                                                    <i class="ki-duotone ki-eye fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>Detail
                                                </button>
                                            @else
                                                <a href="{{ route_metronic('detail_isian_rubrik', [$dataRubrik->kode_rubrik]) }}" class="btn btn-sm btn-light-info">
                                                    <i class="ki-duotone ki-eye fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>Detail
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- ===== Overlay proses generate ===== --}}
<div id="generateOverlay">
    <div class="generate-overlay-card">
        <div class="generate-spinner mb-6">
            <span></span><span></span><span></span>
        </div>
        <h3 class="fw-bolder text-gray-900 mb-2" id="overlayTitle">Memproses Generate Point</h3>
        <p class="text-gray-600 fs-6 mb-0" id="overlayDesc">Sistem sedang merekapitulasi seluruh point rubrik. Mohon jangan menutup atau me-refresh halaman ini.</p>
        <div class="generate-progress mt-6"><div class="generate-progress-bar"></div></div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .gpr-stat { border-radius: 1rem; box-shadow: 0 8px 20px rgba(0,0,0,.12); transition: transform .25s ease, box-shadow .25s ease; }
    .gpr-stat:hover { transform: translateY(-5px); box-shadow: 0 14px 28px rgba(0,0,0,.2) !important; }

    #generateOverlay {
        display: none; position: fixed; inset: 0; z-index: 2000;
        background: rgba(15, 23, 42, .55); backdrop-filter: blur(6px);
        align-items: center; justify-content: center;
    }
    #generateOverlay.show { display: flex; }
    .generate-overlay-card {
        background: #fff; border-radius: 20px; padding: 48px 40px; text-align: center;
        max-width: 440px; width: 90%; box-shadow: 0 24px 60px rgba(0,0,0,.3);
        animation: overlayPop .3s cubic-bezier(.2,.8,.2,1);
    }
    @keyframes overlayPop { from { transform: scale(.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .generate-spinner { display: inline-flex; gap: 8px; align-items: flex-end; height: 44px; }
    .generate-spinner span {
        width: 12px; height: 12px; border-radius: 50%;
        background: linear-gradient(135deg, #0ea5e9, #2563eb);
        animation: spinnerBounce 1.2s ease-in-out infinite;
    }
    .generate-spinner span:nth-child(2) { animation-delay: .18s; }
    .generate-spinner span:nth-child(3) { animation-delay: .36s; }
    @keyframes spinnerBounce { 0%, 80%, 100% { transform: translateY(0); opacity: .5; } 40% { transform: translateY(-18px); opacity: 1; } }
    .generate-progress { height: 6px; width: 100%; background: #eef2f7; border-radius: 100px; overflow: hidden; }
    .generate-progress-bar {
        height: 100%; width: 30%; border-radius: 100px;
        background: linear-gradient(90deg, #0ea5e9, #2563eb);
        animation: progressIndeterminate 1.4s ease-in-out infinite;
    }
    @keyframes progressIndeterminate {
        0% { margin-left: -30%; } 100% { margin-left: 100%; }
    }
</style>
@endpush

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
    <script>
        function showGenerateOverlay(title, desc) {
            var t = document.getElementById('overlayTitle');
            var d = document.getElementById('overlayDesc');
            if (t && title) { t.textContent = title; }
            if (d && desc) { d.textContent = desc; }
            var o = document.getElementById('generateOverlay');
            if (o) { o.classList.add('show'); }
        }

        // Konfirmasi generik: pakai SweetAlert bila tersedia, jika tidak fallback ke confirm().
        function konfirmasiProses(opts) {
            var title = opts.title, text = opts.text, confirmText = opts.confirmText, onConfirm = opts.onConfirm;
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'question',
                    title: title,
                    text: text,
                    showCancelButton: true,
                    confirmButtonText: confirmText,
                    cancelButtonText: 'Batal',
                    buttonsStyling: false,
                    customClass: { confirmButton: 'btn btn-primary', cancelButton: 'btn btn-light' }
                }).then(function (res) {
                    if (res.isConfirmed) { onConfirm(); }
                });
            } else {
                if (window.confirm(title + '\n\n' + text)) { onConfirm(); }
            }
        }

        function confirmGenerate(btn) {
            var url = btn.getAttribute('data-url');
            konfirmasiProses({
                title: 'Mulai Generate Point?',
                text: 'Sistem akan merekapitulasi seluruh point rubrik pada periode aktif.',
                confirmText: 'Ya, Generate',
                onConfirm: function () {
                    showGenerateOverlay('Memproses Generate Point', 'Sistem sedang merekapitulasi seluruh point rubrik. Mohon jangan menutup atau me-refresh halaman ini.');
                    window.location.href = url;
                }
            });
        }

        function confirmPerbarui(btn) {
            var url = btn.getAttribute('data-url');
            var nama = btn.getAttribute('data-nama') || 'rubrik ini';
            konfirmasiProses({
                title: 'Perbarui Point?',
                text: 'Point untuk "' + nama + '" akan dihitung ulang sesuai data terbaru.',
                confirmText: 'Ya, Perbarui',
                onConfirm: function () {
                    showGenerateOverlay('Memperbarui Point Rubrik', 'Sedang menghitung ulang point untuk ' + nama + '.');
                    window.location.href = url;
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (window.jQuery && $('#table').length) {
                initMetronicDataTable('#table', '#searchTable');
            }
        });
    </script>
@endpush
