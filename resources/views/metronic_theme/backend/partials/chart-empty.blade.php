@php
    $icon = $icon ?? 'ki-chart-simple';
    $title = $title ?? 'Belum ada data';
    $desc = $desc ?? 'Data akan ditampilkan di sini setelah tersedia.';
@endphp
<div class="d-flex flex-column flex-center text-center py-15 w-100">
    <div class="chart-empty-badge d-flex flex-center mb-5">
        <i class="ki-duotone {{ $icon }} fs-3x text-primary">
            <span class="path1"></span><span class="path2"></span><span class="path3"></span>
            <span class="path4"></span><span class="path5"></span><span class="path6"></span>
        </i>
    </div>
    <span class="fw-bold text-gray-800 fs-5 mb-1">{{ $title }}</span>
    <span class="fw-semibold text-gray-500 fs-7" style="max-width: 320px;">{{ $desc }}</span>
</div>
