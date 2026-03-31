<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PostDisasterReportsExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $reports;

    public function __construct($reports)
    {
        $this->reports = $reports;
    }

    public function array(): array
    {
        $data = [];
        $no = 1;

        // Group by sector
        $groupedBySector = $this->reports->groupBy('sector_id');

        foreach ($groupedBySector as $sectorId => $sectorReports) {
            $firstReport = $sectorReports->first();
            $sectorName = $firstReport->sector->name ?? 'Tidak Ada Sektor';

            // Sector Header Row
            $data[] = [
                $no++,
                strtoupper($sectorName),
                '', '', '', '', '', '', '', '', '', '', '', ''
            ];

            // Add reports for this sector
            foreach ($sectorReports as $report) {
                // Calculate volumes and values from assessments
                $volumeRB = 0; $volumeRS = 0; $volumeRR = 0;
                $nilaiRB = 0; $nilaiRS = 0; $nilaiRR = 0;

                if ($report->assessments && $report->assessments->count() > 0) {
                    foreach ($report->assessments as $assessment) {
                        if ($assessment->is_checked && $assessment->measurement_type === 'kerusakan') {
                            $componentCount = $assessment->component_count ?? 0;
                            $damageWeight = $assessment->damage_weight ?? 0;
                            $value = $assessment->value ?? 0;

                            // Kategorisasi berdasarkan bobot kerusakan
                            if ($damageWeight >= 70) {
                                // Rusak Berat (70-100%)
                                $volumeRB += $componentCount;
                                $nilaiRB += $value;
                            } elseif ($damageWeight >= 30) {
                                // Rusak Sedang (30-69%)
                                $volumeRS += $componentCount;
                                $nilaiRS += $value;
                            } else {
                                // Rusak Ringan (0-29%)
                                $volumeRR += $componentCount;
                                $nilaiRR += $value;
                            }
                        }
                    }
                }

                // Main report row
                $data[] = [
                    '',
                    '  ' . ($report->subsector->name ?? $report->facility->name ?? $report->infrastructure->name ?? 'Detail Kerusakan'),
                    ($report->subdistrict->name ?? '-') . ' / ' . ($report->village->name ?? '-'),
                    $volumeRB > 0 ? $volumeRB : '',
                    $volumeRS > 0 ? $volumeRS : '',
                    $volumeRR > 0 ? $volumeRR : '',
                    $report->unit ?? '-',
                    $report->unit_price ? number_format($report->unit_price, 0, ',', '.') : '-',
                    $nilaiRB > 0 ? number_format($nilaiRB, 0, ',', '.') : '',
                    $nilaiRS > 0 ? number_format($nilaiRS, 0, ',', '.') : '',
                    $nilaiRR > 0 ? number_format($nilaiRR, 0, ',', '.') : '',
                    $report->estimated_damage ? number_format($report->estimated_damage, 0, ',', '.') : '-',
                    $report->estimated_loss ? number_format($report->estimated_loss, 0, ',', '.') : '-',
                    $report->total_estimated ? number_format($report->total_estimated, 0, ',', '.') : '-',
                    $report->notes ?? '',
                ];

                // If report has assessments, add them as sub-rows for details
                if ($report->assessments && $report->assessments->count() > 0) {
                    foreach ($report->assessments as $assessment) {
                        if ($assessment->is_checked && $assessment->indicator) {
                            $damageWeight = $assessment->damage_weight ?? 0;
                            $componentCount = $assessment->component_count ?? 0;
                            $value = $assessment->value ?? 0;

                            // Determine damage level for display
                            $damageLevel = '';
                            if ($assessment->measurement_type === 'kerusakan') {
                                if ($damageWeight >= 70) {
                                    $damageLevel = ' (RB)';
                                } elseif ($damageWeight >= 30) {
                                    $damageLevel = ' (RS)';
                                } else {
                                    $damageLevel = ' (RR)';
                                }
                            }

                            // Get sub-indicator names
                            $subIndicatorNames = '';
                            if ($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids)) {
                                $subIndicators = \App\Models\DamageSubIndicator::whereIn('id', $assessment->sub_indicator_ids)
                                    ->pluck('name')
                                    ->toArray();
                                $subIndicatorNames = !empty($subIndicators) ? ' [' . implode(', ', $subIndicators) . ']' : '';
                            }

                            $data[] = [
                                '',
                                '    • ' . $assessment->indicator->component . $damageLevel . $subIndicatorNames,
                                '',
                                $assessment->measurement_type === 'kerusakan' && $damageWeight >= 70 ? $componentCount : '',
                                $assessment->measurement_type === 'kerusakan' && $damageWeight >= 30 && $damageWeight < 70 ? $componentCount : '',
                                $assessment->measurement_type === 'kerusakan' && $damageWeight < 30 ? $componentCount : '',
                                '-',
                                '-',
                                $assessment->measurement_type === 'kerusakan' && $damageWeight >= 70 ? number_format($value, 0, ',', '.') : '',
                                $assessment->measurement_type === 'kerusakan' && $damageWeight >= 30 && $damageWeight < 70 ? number_format($value, 0, ',', '.') : '',
                                $assessment->measurement_type === 'kerusakan' && $damageWeight < 30 ? number_format($value, 0, ',', '.') : '',
                                $assessment->measurement_type === 'kerusakan' ? number_format($value, 0, ',', '.') : '',
                                $assessment->measurement_type === 'kerugian' ? number_format($value, 0, ',', '.') : '',
                                number_format($value, 0, ',', '.'),
                                $assessment->notes ?? '',
                            ];
                        }
                    }
                }
            }

            // Empty row as separator
            $data[] = ['', '', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Sektor/Sub Sektor Kegiatan',
            'Lokasi (Kecamatan/Desa)',
            'Volume RB',
            'Volume RS',
            'Volume RR',
            'Satuan',
            'Harga Satuan (Rp)',
            'Nilai Kerusakan Berat',
            'Nilai Kerusakan Sedang',
            'Nilai Kerusakan Ringan',
            'Nilai Kerusakan (Rp)',
            'Nilai Kerugian (Rp)',
            'Total Kerusakan dan Kerugian',
            'Keterangan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:O1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0070C0'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Set row height for header
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Auto-size rows and wrap text
        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        $sheet->getStyle('A1:O1000')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:O1000')->getAlignment()->setVertical(Alignment::VERTICAL_TOP);

        // Borders for all data
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:O' . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
        ]);

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // No
            'B' => 40,  // Sektor/Sub Sektor
            'C' => 25,  // Lokasi
            'D' => 12,  // Volume RB
            'E' => 12,  // Volume RS
            'F' => 12,  // Volume RR
            'G' => 12,  // Satuan
            'H' => 18,  // Harga Satuan
            'I' => 18,  // Nilai Kerusakan Berat
            'J' => 18,  // Nilai Kerusakan Sedang
            'K' => 18,  // Nilai Kerusakan Ringan
            'L' => 20,  // Nilai Kerusakan
            'M' => 20,  // Nilai Kerugian
            'N' => 22,  // Total
            'O' => 30,  // Keterangan
        ];
    }

    public function title(): string
    {
        return 'Laporan Pasca Bencana';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Add title rows
                $event->sheet->insertNewRowBefore(1, 2);

                // Title
                $event->sheet->setCellValue('A1', 'TABEL KERUSAKAN DAN KERUGIAN');
                $event->sheet->mergeCells('A1:O1');
                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Subtitle
                $event->sheet->setCellValue('A2', 'PENGKAJIAN KEBUTUHAN PASCABENCANA - TAHUN ' . now()->year);
                $event->sheet->mergeCells('A2:O2');
                $event->sheet->getStyle('A2')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
            },
        ];
    }
}
