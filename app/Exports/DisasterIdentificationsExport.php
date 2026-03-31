<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class DisasterIdentificationsExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $identifications;

    public function __construct($identifications)
    {
        $this->identifications = $identifications;
    }

    public function array(): array
    {
        $data = [];
        $rowNumber = 1;

        foreach ($this->identifications as $item) {
            // Main identification info
            $data[] = [
                $rowNumber++,
                $item->disasterReport->title ?? '-',
                $item->disasterCategory->name ?? '-',
                $item->date->format('d M Y') . ($item->time ? ' ' . $item->time->format('H:i') : ''),
                $item->location_name ?? '-',
                $item->latitude && $item->longitude ? $item->latitude . ', ' . $item->longitude : '-',
                $item->cause ?? '-',
                $item->chronology ?? '-',
                '', // Victims info akan di row terpisah
                '', // Damage akan di row terpisah
                number_format($item->losses ?? 0, 0, ',', '.'),
                $item->actions_taken ?? '-',
                $item->urgent_needs ?? '-',
                $item->creator->name ?? '-',
                $item->created_at->format('d M Y H:i'),
            ];

            // Victims data (sub-rows)
            if ($item->disasterVictims && $item->disasterVictims->count() > 0) {
                $totalJiwa = 0;
                foreach ($item->disasterVictims as $victim) {
                    $data[] = [
                        '', // No
                        '', // Report
                        '', // Category
                        '', // Date
                        '', // Location
                        '', // Koordinat
                        '', // Cause
                        '', // Chronology
                        // Victim info
                        'KK: ' . $victim->nomor_kk . ' | ' .
                        'Jiwa: ' . $victim->jumlah_jiwa . ' | ' .
                        'Kepala: ' . ($victim->nama_kepala_keluarga ?? '-') . ' | ' .
                        'HP: ' . ($victim->no_hp ?? '-'),
                        '', // Damage
                        '', // Losses
                        '', // Actions
                        '', // Needs
                        '', // Creator
                        '', // Created at
                    ];
                    $totalJiwa += $victim->jumlah_jiwa;
                }
                // Total victims summary
                $data[] = [
                    '', '', '', '', '', '', '', '',
                    'TOTAL KORBAN: ' . $totalJiwa . ' jiwa dari ' . $item->disasterVictims->count() . ' KK',
                    '', '', '', '', '', ''
                ];
            }

            // Damages data (sub-rows)
            if (!empty($item->damages) && is_array($item->damages)) {
                foreach ($item->damages as $damage) {
                    $itemName = $damage['item'] ?? '-';
                    $quantity = $damage['quantity'] ?? 1;
                    $estimatedLoss = $damage['estimated_loss'] ?? 0;

                    $data[] = [
                        '', '', '', '', '', '', '', '',
                        '', // Victims
                        $itemName . ' (' . $quantity . ' unit): Rp ' . number_format($estimatedLoss, 0, ',', '.'),
                        '', '', '', '', ''
                    ];
                }
            }

            // Add empty row as separator
            $data[] = ['', '', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Laporan Bencana',
            'Kategori',
            'Tanggal & Waktu',
            'Lokasi',
            'Koordinat',
            'Penyebab',
            'Kronologi',
            'Data Korban (per KK)',
            'Detail Kerusakan',
            'Total Kerugian (Rp)',
            'Tindakan Dilakukan',
            'Kebutuhan Mendesak',
            'Dibuat Oleh',
            'Dibuat Pada',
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
                'startColor' => ['rgb' => '3498DB'],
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
        $sheet->getRowDimension(1)->setRowHeight(25);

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
            'B' => 35,  // Laporan
            'C' => 18,  // Kategori
            'D' => 18,  // Tanggal
            'E' => 25,  // Lokasi
            'F' => 20,  // Koordinat
            'G' => 30,  // Penyebab
            'H' => 35,  // Kronologi
            'I' => 45,  // Korban
            'J' => 30,  // Kerusakan
            'K' => 20,  // Kerugian
            'L' => 30,  // Tindakan
            'M' => 25,  // Kebutuhan
            'N' => 18,  // Dibuat oleh
            'O' => 18,  // Dibuat pada
        ];
    }

    public function title(): string
    {
        return 'Identifikasi Bencana';
    }
}
