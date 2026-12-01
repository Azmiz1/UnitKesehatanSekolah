<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KunjunganExport implements FromCollection, WithColumnWidths, WithEvents, WithHeadings, WithMapping, WithStyles
{
    private $no = 0;

    protected $cari;

    protected $tanggal;

    public function __construct($cari = null, $tanggal = null)
    {
        $this->cari = $cari;
        $this->tanggal = $tanggal;
    }

    public function collection(): Collection
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->when($this->cari, function ($query) {
                $query->whereHas('siswa', function ($q) {
                    $q->where('nama', 'like', '%'.$this->cari.'%');
                });
            })
            ->when($this->tanggal, function ($query) {
                $query->whereDate(
                    'tanggal_kunjungan',
                    $this->tanggal
                );
            })
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Siswa',
            'Kelas',
            'Keluhan',
            'Obat',
            'Jumlah',
        ];
    }

    public function map($kunjungan): array
    {
        $this->no++;

        return [
            $this->no,
            $kunjungan->tanggal_kunjungan
                ? Carbon::parse($kunjungan->tanggal_kunjungan)->format('d-m-Y')
                : '-',
            $kunjungan->siswa->nama ?? 'Siswa Dihapus',
            $kunjungan->siswa->kelas ?? '-',
            $kunjungan->keluhan ?? '-',
            $kunjungan->obat->nama_obat ?? 'Obat Dihapus',
            ($kunjungan->jumlah ?? 0).' '.
                ($kunjungan->obat->satuan ?? ''),
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 18,
            'C' => 25,
            'D' => 12,
            'E' => 40,
            'F' => 25,
            'G' => 15,
            'H' => 35,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => '',
                    ],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();

                // Wrap text
                $sheet->getStyle("E2:E{$lastRow}")
                    ->getAlignment()
                    ->setWrapText(true);

                // Vertical alignment
                $sheet->getStyle("A1:H{$lastRow}")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                // Border tabel
                $sheet->getStyle("A1:G{$lastRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Tinggi header
                $sheet->getRowDimension(1)->setRowHeight(25);

                // Freeze header
                $sheet->freezePane('A2');

                // Filter Excel
                $sheet->setAutoFilter("A1:H{$lastRow}");
            },
        ];
    }
}
