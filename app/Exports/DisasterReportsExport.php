<?php

namespace App\Exports;

use App\Models\DisasterReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class DisasterReportsExport implements FromCollection, WithHeadings, WithStyles, WithTitle, ShouldAutoSize, WithMapping, WithEvents
{
    protected $records;

    public function __construct($records = null)
    {
        $this->records = $records;
    }

    public function collection()
    {
        if ($this->records) {
            return collect($this->records);
        }

        return DisasterReport::with(['user', 'admin', 'tim', 'category'])->get();
    }

    public function map($report): array
    {
        try {
            return [
                $report->id ?? '',
                $report->title ?? '',
                $report->category ? $report->category->name : '-',
                $report->user ? $report->user->name : '-',
                $report->user ? $report->user->phone : '-',
                $report->description ?? '',
                $report->location_name ?? '',
                $report->latlong ?? '',
                ($report->distance ?? 0) . ' KM',
                $this->getStatusLabel($report->status ?? 'sent'),
                $report->admin ? $report->admin->name : '-',
                $report->tim ? $report->tim->name : '-',
                $report->tim ? $report->tim->phone : '-',
                $report->created_at ? $report->created_at->format('d/m/Y H:i') : '',
                $report->updated_at ? $report->updated_at->format('d/m/Y H:i') : '',
            ];
        } catch (\Exception $e) {
            \Log::error('Error mapping report ID ' . ($report->id ?? 'unknown') . ': ' . $e->getMessage());
            return [
                $report->id ?? '',
                'Error',
                '-',
                '-',
                '-',
                'Error processing this record',
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                '-',
                '',
                '',
            ];
        }
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul Laporan',
            'Kategori Bencana',
            'Nama Pelapor',
            'No. HP Pelapor',
            'Deskripsi',
            'Lokasi',
            'Koordinat (Lat, Long)',
            'Jarak dari Kantor',
            'Status',
            'Admin Penanganan',
            'Tim Penanganan',
            'No. HP Tim',
            'Tanggal Dibuat',
            'Terakhir Diupdate',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        try {
            // Header row styling
            $sheet->getStyle('1')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4472C4'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            // Set row height for header
            $sheet->getRowDimension('1')->setRowHeight(20);

            return [];
        } catch (\Exception $e) {
            \Log::error('Error applying styles: ' . $e->getMessage());
            return [];
        }
    }

    public function title(): string
    {
        return 'Laporan Bencana';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                try {
                    $sheet = $event->sheet->getDelegate();

                    // Get highest row and column
                    $highestRow = $sheet->getHighestRow();
                    $highestColumn = $sheet->getHighestColumn();

                    // Apply borders to all cells
                    $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['argb' => 'FFD3D3D3'],
                            ],
                        ],
                    ]);

                    // Apply alternating row colors (excluding header)
                    for ($row = 2; $row <= $highestRow; $row++) {
                        if ($row % 2 == 0) {
                            $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->applyFromArray([
                                'fill' => [
                                    'fillType' => Fill::FILL_SOLID,
                                    'startColor' => ['argb' => 'FFF8F9FA'],
                                ],
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::error('Error in AfterSheet event: ' . $e->getMessage());
                }
            },
        ];
    }

    private function getStatusLabel($status)
    {
        return match($status) {
            'sent' => 'Terkirim',
            'accepted' => 'Diterima',
            'otw' => 'Dalam Perjalanan',
            'process' => 'Dalam Proses',
            'finish' => 'Selesai',
            default => ucfirst($status),
        };
    }
}
