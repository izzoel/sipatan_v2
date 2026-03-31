<?php

namespace App\Exports;

use App\Models\PostDisasterReport;
use App\Models\PostDisasterDamageDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Export class untuk mengekspor Damage Details ke Excel
 *
 * Digunakan untuk mengekspor checklist kerusakan dari laporan pasca bencana
 */
class DamageDetailsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles, WithColumnWidths
{
    protected $reportId;
    protected $report;
    protected $rowNumber = 0;

    public function __construct($reportId)
    {
        $this->reportId = $reportId;
        $this->report = PostDisasterReport::with(['sector', 'subsector', 'subdistrict', 'village'])
            ->find($reportId);
    }

    /**
     * Get collection of damage details
     */
    public function collection()
    {
        return PostDisasterDamageDetail::with([
            'damageIndicator.sector',
            'damageIndicator.subsector',
            'damageIndicator.facility',
            'damageIndicator.infrastructure',
            'creator',
        ])
            ->where('post_disaster_report_id', $this->reportId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Define headings untuk Excel
     */
    public function headings(): array
    {
        return [
            ['CHECKLIST KERUSAKAN PASCA BENCANA'],
            [''],
            ['Judul Laporan:', $this->report->report_title ?? '-'],
            ['Sektor:', $this->report->sector->name ?? '-'],
            ['Subsektor:', $this->report->subsector->name ?? '-'],
            ['Lokasi:', ($this->report->village->name ?? '-') . ', ' . ($this->report->subdistrict->name ?? '-')],
            ['Tanggal Export:', date('d F Y, H:i')],
            [''],
            [
                'No',
                'Komponen',
                'Sektor',
                'Subsektor',
                'Fasilitas',
                'Infrastruktur',
                'Tingkat Kerusakan',
                'Harga Satuan',
                'Nilai Kerusakan',
                'Catatan',
                'Dibuat Oleh',
                'Tanggal',
            ],
        ];
    }

    /**
     * Map data untuk setiap row
     */
    public function map($damageDetail): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $damageDetail->damageIndicator->component ?? '-',
            $damageDetail->damageIndicator->sector->name ?? '-',
            $damageDetail->damageIndicator->subsector->name ?? '-',
            $damageDetail->damageIndicator->facility->name ?? '-',
            $damageDetail->damageIndicator->infrastructure->name ?? '-',
            ucfirst($damageDetail->damage_level),
            $damageDetail->unit_price ? 'Rp ' . number_format($damageDetail->unit_price, 0, ',', '.') : '-',
            $damageDetail->total_damage_value ? 'Rp ' . number_format($damageDetail->total_damage_value, 0, ',', '.') : '-',
            $damageDetail->notes ?? '-',
            $damageDetail->creator->name ?? '-',
            $damageDetail->created_at ? $damageDetail->created_at->format('d/m/Y H:i') : '-',
        ];
    }

    /**
     * Set title untuk worksheet
     */
    public function title(): string
    {
        return 'Checklist Kerusakan';
    }

    /**
     * Apply styles ke worksheet
     */
    public function styles(Worksheet $sheet)
    {
        $totalRows = $this->rowNumber + 9; // 9 adalah jumlah baris header
        $totalDataRows = $this->rowNumber;

        // Style untuk judul utama
        $sheet->mergeCells('A1:L1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style untuk info laporan (baris 3-7)
        $sheet->getStyle('A3:A7')->applyFromArray([
            'font' => ['bold' => true],
        ]);

        // Style untuk header tabel (baris 9)
        $sheet->getStyle('A9:L9')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Borders untuk seluruh tabel
        $sheet->getStyle('A9:L' . $totalRows)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Alignment untuk data
        $sheet->getStyle('A10:L' . $totalRows)->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);

        // Center alignment untuk kolom nomor dan tingkat kerusakan
        $sheet->getStyle('A10:A' . $totalRows)->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getStyle('G10:G' . $totalRows)->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Right alignment untuk kolom harga
        $sheet->getStyle('H10:I' . $totalRows)->applyFromArray([
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ]);

        // Tambahkan baris total di bawah
        $totalRow = $totalRows + 1;
        $sheet->mergeCells('A' . $totalRow . ':H' . $totalRow);
        $sheet->setCellValue('A' . $totalRow, 'TOTAL KERUSAKAN');
        $sheet->setCellValue('I' . $totalRow, '=SUM(I10:I' . $totalRows . ')');

        $sheet->getStyle('A' . $totalRow . ':L' . $totalRow)->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E7E6E6'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        return [];
    }

    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 20,  // Komponen
            'C' => 15,  // Sektor
            'D' => 15,  // Subsektor
            'E' => 15,  // Fasilitas
            'F' => 15,  // Infrastruktur
            'G' => 15,  // Tingkat Kerusakan
            'H' => 15,  // Harga Satuan
            'I' => 18,  // Nilai Kerusakan
            'J' => 30,  // Catatan
            'K' => 15,  // Dibuat Oleh
            'L' => 15,  // Tanggal
        ];
    }
}
