<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Nominatif Remunerasi{{ $periode ? ' - ' . $periode->nama_periode : '' }}</title>
    <style>
        @page { margin: 14mm 10mm; }
        * { box-sizing: border-box; }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            color: #1a1a2e;
            font-size: 10px;
            margin: 0;
        }
        .header { border-bottom: 3px solid #1b2559; padding-bottom: 10px; margin-bottom: 8px; text-align: center; }
        .header h1 { font-size: 15px; margin: 0; letter-spacing: .3px; text-transform: uppercase; }
        .header h2 { font-size: 12px; margin: 3px 0 0; font-weight: 600; color: #333; }
        .header p { margin: 3px 0 0; font-size: 10px; color: #555; }

        .meta { width: 100%; margin: 10px 0; font-size: 10px; }
        .meta td { padding: 0; }
        .meta .right { text-align: right; }
        .meta .badge { background: #eef2ff; border: 1px solid #dbe3ff; border-radius: 4px; padding: 3px 8px; }

        .summary { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 6px 0 12px; }
        .summary td {
            border: 1px solid #e4e8f2;
            border-radius: 6px;
            padding: 7px 10px;
            width: 20%;
            vertical-align: top;
        }
        .summary .lbl { color: #6b7280; font-size: 9px; text-transform: uppercase; letter-spacing: .4px; }
        .summary .val { font-size: 12px; font-weight: 700; margin-top: 3px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #d7dbe6; padding: 4px 6px; }
        table.data thead th {
            background: #1b2559;
            color: #fff;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }
        table.data tbody tr:nth-child(even) { background: #f7f8fc; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        table.data tfoot td { font-weight: 700; background: #eef2ff; }

        .sign { width: 100%; margin-top: 34px; }
        .sign td { font-size: 10px; }
        .sign .box { width: 240px; text-align: center; }
        .sign .space { height: 55px; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
    @php
        $fmtRp = function ($v) { return 'Rp ' . number_format((float) $v, 0, ',', '.'); };
    @endphp

    <div class="header">
        <h1>Laporan Nominatif Remunerasi</h1>
        <h2>Politeknik Kesehatan Kementerian Kesehatan Bengkulu</h2>
        <p>{{ $periode ? 'Periode: ' . $periode->nama_periode : 'Semua Periode' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td><span class="badge">Total Dosen: <strong>{{ number_format($ringkasan['total_dosen']) }}</strong></span></td>
            <td class="right muted">Dicetak: {{ now()->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td><div class="lbl">Total Gaji BLU</div><div class="val">{{ $fmtRp($ringkasan['total_gaji_blu']) }}</div></td>
            <td><div class="lbl">Total Insentif</div><div class="val">{{ $fmtRp($ringkasan['total_insentif']) }}</div></td>
            <td><div class="lbl">Total Potongan Pajak</div><div class="val">{{ $fmtRp($ringkasan['total_pajak']) }}</div></td>
            <td><div class="lbl">Total Remun Dibayarkan</div><div class="val">{{ $fmtRp($ringkasan['total_remun']) }}</div></td>
            <td><div class="lbl">Total Remun / Bulan</div><div class="val">{{ $fmtRp($ringkasan['total_remun_bulan']) }}</div></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dosen / NIP</th>
                <th>Jab. Fungsional</th>
                <th>Jab. DT</th>
                <th>Grade</th>
                <th class="text-end">Gaji BLU</th>
                <th class="text-end">Total Insentif</th>
                <th class="text-end">Harga Point</th>
                <th class="text-center">Total Point</th>
                <th class="text-center">Gol.</th>
                <th class="text-center">Pajak</th>
                <th class="text-end">Potongan Pajak</th>
                <th class="text-end">Remun Diterima</th>
                <th class="text-end">Remun / Bulan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($baris as $i => $b)
                @php $c = $b['calc']; $d = $b['dosen']; @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $d->nama }}<br><small class="muted">{{ $d->nip }}</small></td>
                    <td>{{ $c['jabatan_fungsional'] }}</td>
                    <td>{{ $c['jabatan_dt'] }}</td>
                    <td class="text-center">{{ $c['grade'] ?: '-' }}</td>
                    <td class="text-end">{{ $fmtRp($c['gaji_blu']) }}</td>
                    <td class="text-end">{{ $fmtRp($c['total_insentif']) }}</td>
                    <td class="text-end">{{ $fmtRp($c['harga_per_poin']) }}</td>
                    <td class="text-center">{{ rtrim(rtrim(number_format($c['total_point'], 2, ',', '.'), '0'), ',') }}</td>
                    <td class="text-center">{{ $c['golongan'] }}</td>
                    <td class="text-center">{{ $c['pajak_persen'] }}%</td>
                    <td class="text-end">{{ $fmtRp($c['potongan_pajak']) }}</td>
                    <td class="text-end">{{ $fmtRp($c['remun_diterima']) }}</td>
                    <td class="text-end">{{ $fmtRp($c['remun_diterima_bulan']) }}</td>
                </tr>
            @empty
                <tr><td colspan="14" class="text-center muted" style="padding:20px;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-end">TOTAL</td>
                <td class="text-end">{{ $fmtRp($ringkasan['total_gaji_blu']) }}</td>
                <td class="text-end">{{ $fmtRp($ringkasan['total_insentif']) }}</td>
                <td colspan="4"></td>
                <td class="text-end">{{ $fmtRp($ringkasan['total_pajak']) }}</td>
                <td class="text-end">{{ $fmtRp($ringkasan['total_remun']) }}</td>
                <td class="text-end">{{ $fmtRp($ringkasan['total_remun_bulan']) }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="sign">
        <tr>
            <td></td>
            <td class="box">
                <div>Bengkulu, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Mengetahui,</div>
                <div class="space"></div>
                <div style="border-top:1px solid #333; padding-top:4px;">Direktur</div>
            </td>
        </tr>
    </table>
</body>
</html>
