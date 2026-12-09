<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ApprovalReportExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithCustomStartCell, WithEvents, WithHeadings, WithMapping, WithStyles
{
    public function __construct(private Collection $rows, private array $meta = []) {}

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function startCell(): string
    {
        return 'A6';
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Pengajuan',
            'Tanggal Pengajuan',
            'Kategori',
            'Judul Dokumen',
            'Pemohon',
            'Unit',
            'Approver',
            'Nominal (Rp)',
            'Status',
            'Tanggal Keputusan',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->request_number,
            $row->created_at?->format('d/m/Y'),
            $row->category?->name,
            $row->title,
            $row->requester?->name,
            $row->requester?->department?->name,
            $row->approver?->name,
            $row->amount !== null ? (float) $row->amount : null,
            $row->status()->label(),
            ($row->approved_at ?? $row->rejected_at ?? $row->revoked_at)?->format('d/m/Y H:i'),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'I' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            6 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '102A43']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                $sheet->mergeCells('A1:K1');
                $sheet->setCellValue('A1', 'LAPORAN PENGAJUAN DOKUMEN');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '102A43']],
                ]);

                $sheet->mergeCells('A2:K2');
                $sheet->setCellValue('A2', $this->meta['organization'] ?? 'SIAP Document Approval');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => '486581']],
                ]);

                $sheet->mergeCells('A3:K3');
                $sheet->setCellValue('A3', 'Periode: '.($this->meta['period'] ?? '-').'  |  Dicetak: '.now()->translatedFormat('d F Y H:i').' WIB');
                $sheet->getStyle('A3')->applyFromArray([
                    'font' => ['size' => 9, 'color' => ['rgb' => '627D98']],
                ]);

                $sheet->getRowDimension(6)->setRowHeight(24);

                if ($lastRow >= 6) {
                    $sheet->getStyle('A6:K'.$lastRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'D9E2EC'],
                            ],
                        ],
                        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    ]);
                }

                $sheet->freezePane('A7');
                $sheet->setAutoFilter('A6:K'.$lastRow);
            },
        ];
    }
}
