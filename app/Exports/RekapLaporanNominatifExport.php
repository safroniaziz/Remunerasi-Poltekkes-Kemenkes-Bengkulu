<?php

namespace App\Exports;

use App\Services\RemunerasiService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapLaporanNominatifExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting, WithEvents, WithTitle
{
    protected $data;

    public function __construct($nominatifs)
    {
        $this->data = $nominatifs;
    }

    public function collection()
    {
        $rows = [];
        foreach ($this->data as $index => $nominatif) {
            $dosen = $nominatif->dosen;
            if (! $dosen) {
                continue;
            }

            $c = RemunerasiService::hitung($dosen, $nominatif->total_point);

            $rows[] = [
                $index + 1,
                $dosen->nip,
                $dosen->nama,
                $c['jabatan_fungsional'],
                $c['jabatan_dt'],
                $c['grade'],
                $c['gaji_blu'],
                $c['total_insentif'],
                $c['harga_per_poin'],
                $c['total_point'],
                $c['golongan'],
                $c['pajak_persen'],
                $c['remun_bruto'],
                $c['potongan_pajak'],
                $c['remun_diterima'],
                $c['remun_diterima_bulan'],
            ];
        }

        return new Collection($rows);
    }

    public function headings(): array
    {
        return [
            'No',
            'NIP',
            'Nama Dosen',
            'Jabatan Fungsional',
            'Jabatan DT',
            'Grade Jabatan',
            'Gaji BLU',
            'Total Insentif',
            'Harga Point',
            'Total Point',
            'Golongan',
            'Pajak (%)',
            'Total Remun',
            'Potongan Pajak',
            'Remun Diterima',
            'Remun Diterima / Bulan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => '"Rp" #,##0',
            'H' => '"Rp" #,##0',
            'I' => '"Rp" #,##0',
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'L' => '0"%"',
            'M' => '"Rp" #,##0',
            'N' => '"Rp" #,##0',
            'O' => '"Rp" #,##0',
            'P' => '"Rp" #,##0',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->freezePane('A2');
                $event->sheet->setAutoFilter('A1:P1');
            },
        ];
    }

    public function title(): string
    {
        return 'Laporan Keuangan';
    }
}
