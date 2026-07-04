<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Nominatif Remunerasi{{ $periode ? ' - ' . $periode->nama_periode : '' }}</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 10mm; }
        * { box-sizing: border-box; }
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1a1a2e;
            font-size: 11px;
            margin: 0;
            padding: 24px;
            background: #f4f6fb;
        }
        .sheet {
            background: #fff;
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 32px;
            box-shadow: 0 6px 24px rgba(0,0,0,.08);
            border-radius: 6px;
        }
        .header {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #1b2559;
            padding-bottom: 14px;
            margin-bottom: 6px;
        }
        .header .title { flex: 1; text-align: center; }
        .header h1 { font-size: 16px; margin: 0; letter-spacing: .3px; text-transform: uppercase; }
        .header h2 { font-size: 13px; margin: 2px 0 0; font-weight: 600; color: #333; }
        .header p { margin: 2px 0 0; font-size: 11px; color: #555; }
        .meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 14px 0;
            font-size: 11px;
        }
        .meta .badge {
            background: #eef2ff;
            border: 1px solid #dbe3ff;
            border-radius: 4px;
            padding: 4px 10px;
        }
        .summary { display: flex; gap: 10px; margin-bottom: 14px; }
        .summary .box {
            flex: 1;
            border: 1px solid #e4e8f2;
            border-radius: 6px;
            padding: 8px 12px;
        }
        .summary .box .lbl { color: #6b7280; font-size: 10px; text-transform: uppercase; letter-spacing: .4px; }
        .summary .box .val { font-size: 14px; font-weight: 700; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d7dbe6; padding: 5px 7px; }
        thead th {
            background: #1b2559;
            color: #fff;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }
        tbody tr:nth-child(even) { background: #f7f8fc; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        tfoot td { font-weight: 700; background: #eef2ff; }
        .sign {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }
        .sign .box { width: 260px; text-align: center; font-size: 11px; }
        .sign .space { height: 60px; }
        .toolbar {
            max-width: 1180px;
            margin: 0 auto 16px;
            text-align: right;
        }
        .toolbar button {
            background: #1b2559;
            color: #fff;
            border: 0;
            padding: 9px 18px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }
        .toolbar button.secondary { background: #6b7280; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { box-shadow: none; border-radius: 0; max-width: none; padding: 0; }
            .toolbar { display: none; }
        }
    </style>
</head>
<body>
    @php
        $fmtRp = function ($v) { return 'Rp ' . number_format((float) $v, 0, ',', '.'); };
    @endphp

    <div class="toolbar">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <button class="secondary" onclick="window.close()">Tutup</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="title">
                <h1>Laporan Nominatif Remunerasi</h1>
                <h2>Politeknik Kesehatan Kementerian Kesehatan Bengkulu</h2>
                <p>{{ $periode ? 'Periode: ' . $periode->nama_periode : 'Semua Periode' }}</p>
            </div>
        </div>

        <div class="meta">
            <span class="badge">Total Dosen: <strong>{{ number_format($ringkasan['total_dosen']) }}</strong></span>
            <span class="badge">Dicetak: {{ now()->format('d/m/Y H:i') }}</span>
        </div>

        <div class="summary">
            <div class="box">
                <div class="lbl">Total Gaji BLU</div>
                <div class="val">{{ $fmtRp($ringkasan['total_gaji_blu']) }}</div>
            </div>
            <div class="box">
                <div class="lbl">Total Insentif</div>
                <div class="val">{{ $fmtRp($ringkasan['total_insentif']) }}</div>
            </div>
            <div class="box">
                <div class="lbl">Total Potongan Pajak</div>
                <div class="val">{{ $fmtRp($ringkasan['total_pajak']) }}</div>
            </div>
            <div class="box">
                <div class="lbl">Total Remun Dibayarkan</div>
                <div class="val">{{ $fmtRp($ringkasan['total_remun']) }}</div>
            </div>
            <div class="box">
                <div class="lbl">Total Remun / Bulan</div>
                <div class="val">{{ $fmtRp($ringkasan['total_remun_bulan']) }}</div>
            </div>
        </div>

        <table>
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
                        <td>{{ $d->nama }}<br><small style="color:#6b7280;">{{ $d->nip }}</small></td>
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
                    <tr><td colspan="14" class="text-center" style="padding:20px;color:#6b7280;">Tidak ada data.</td></tr>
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

        <div class="sign">
            <div class="box">
                <div>Bengkulu, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Mengetahui,</div>
                <div class="space"></div>
                <div style="border-top:1px solid #333; padding-top:4px;">Direktur</div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 400);
        });
    </script>
</body>
</html>
