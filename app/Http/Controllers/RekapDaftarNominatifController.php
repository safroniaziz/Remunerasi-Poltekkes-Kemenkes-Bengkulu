<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Periode;
use Illuminate\Http\Request;
use App\Models\RekapPerDosen;
use App\Services\RemunerasiService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapLaporanNominatifExport;

class RekapDaftarNominatifController extends Controller
{
    private $periode;

    public function __construct()
    {
        $this->periode = Periode::where('is_active', 1)->first();
    }

    private const GOLONGAN_LIST = ['IIIA', 'IIIB', 'IIIC', 'IIID', 'IVA', 'IVB', 'IVC', 'IVD'];

    /**
     * Query dasar rekap per dosen untuk periode aktif, sudah menerapkan filter.
     */
    private function baseQuery(Request $request)
    {
        $nama     = $request->query('nama');
        $jurusan  = $request->query('jurusan');
        $golongan = $request->query('golongan');

        return RekapPerDosen::with('dosen')
            ->where('periode_id', optional($this->periode)->id)
            ->when(!empty($nama), function ($query) use ($nama) {
                $query->whereHas('dosen', function ($q) use ($nama) {
                    $q->where('nama', 'LIKE', '%' . $nama . '%')
                      ->orWhere('nip', 'LIKE', '%' . $nama . '%');
                });
            })
            ->when(!empty($jurusan), function ($query) use ($jurusan) {
                $query->whereHas('dosen', function ($q) use ($jurusan) {
                    $q->where('jurusan', $jurusan);
                });
            })
            ->when(!empty($golongan), function ($query) use ($golongan) {
                $query->whereHas('dosen.pangkatGolongans', function ($q) use ($golongan) {
                    $q->where('is_active', 1)->where('nama_pangkat', $golongan);
                });
            });
    }

    /**
     * Hitung ringkasan (total & rata-rata) atas seluruh data terfilter.
     */
    private function hitungRingkasan(Request $request): array
    {
        $totalDosen    = 0;
        $totalRemun    = 0;
        $totalPajak    = 0;
        $totalInsentif = 0;
        $totalGajiBlu  = 0;

        foreach ($this->baseQuery($request)->get() as $row) {
            if (! $row->dosen) {
                continue;
            }
            $c = RemunerasiService::hitung($row->dosen, $row->total_point);
            $totalDosen++;
            $totalRemun    += $c['remun_diterima'];
            $totalPajak    += $c['potongan_pajak'];
            $totalInsentif += $c['total_insentif'];
            $totalGajiBlu  += $c['gaji_blu'];
        }

        return [
            'total_dosen'       => $totalDosen,
            'total_remun'       => $totalRemun,
            'total_remun_bulan' => $totalRemun / 6,
            'total_pajak'       => $totalPajak,
            'total_insentif'    => $totalInsentif,
            'total_gaji_blu'    => $totalGajiBlu,
            'rata_remun'        => $totalDosen > 0 ? $totalRemun / $totalDosen : 0,
        ];
    }

    public function index(Request $request)
    {
        $nominatifs = $this->baseQuery($request)->paginate(10)->withQueryString();
        $ringkasan  = $this->hitungRingkasan($request);

        $jurusanList = Pegawai::whereNotNull('jurusan')
            ->where('jurusan', '!=', '')
            ->distinct()
            ->orderBy('jurusan')
            ->pluck('jurusan');

        activity()
            ->causedBy(auth()->user()->id)
            ->event('accessed')
            ->log(auth()->user()->nama_user . ' has accessed the Rekap Daftar Nominatif value page.');

        return view('backend.laporan_nominatif.index', [
            'nominatifs'   => $nominatifs,
            'ringkasan'    => $ringkasan,
            'jurusanList'  => $jurusanList,
            'golonganList' => self::GOLONGAN_LIST,
            'periode'      => $this->periode,
            'nama'         => $request->query('nama'),
            'jurusan'      => $request->query('jurusan'),
            'golongan'     => $request->query('golongan'),
        ]);
    }

    public function cetak(Request $request)
    {
        $nominatifs = $this->baseQuery($request)->get();
        $ringkasan  = $this->hitungRingkasan($request);

        $baris = [];
        foreach ($nominatifs as $nominatif) {
            if (! $nominatif->dosen) {
                continue;
            }
            $baris[] = [
                'dosen' => $nominatif->dosen,
                'calc'  => RemunerasiService::hitung($nominatif->dosen, $nominatif->total_point),
            ];
        }

        return view('backend.laporan_nominatif.cetak', [
            'baris'     => $baris,
            'ringkasan' => $ringkasan,
            'periode'   => $this->periode,
        ]);
    }

    public function exportData(Request $request)
    {
        $nominatifs = $this->baseQuery($request)->get();

        $fileName = 'laporan-keuangan-' . now()->format('Ymd-His') . '.xlsx';
        return Excel::download(new RekapLaporanNominatifExport($nominatifs), $fileName);
    }

    public function exportPdf(Request $request)
    {
        $nominatifs = $this->baseQuery($request)->get();
        $ringkasan  = $this->hitungRingkasan($request);

        $baris = [];
        foreach ($nominatifs as $nominatif) {
            if (! $nominatif->dosen) {
                continue;
            }
            $baris[] = [
                'dosen' => $nominatif->dosen,
                'calc'  => RemunerasiService::hitung($nominatif->dosen, $nominatif->total_point),
            ];
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('backend.laporan_nominatif.pdf', [
            'baris'     => $baris,
            'ringkasan' => $ringkasan,
            'periode'   => $this->periode,
            'nama'      => $request->query('nama'),
            'jurusan'   => $request->query('jurusan'),
            'golongan'  => $request->query('golongan'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-keuangan-' . now()->format('Ymd-His') . '.pdf');
    }
}
