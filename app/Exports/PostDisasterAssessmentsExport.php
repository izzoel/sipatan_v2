<?php

namespace App\Exports;

use App\Models\PostDisasterAssessment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PostDisasterAssessmentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $query;
    protected $rowNumber = 0;

    public function __construct($query = null)
    {
        $this->query = $query;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        if ($this->query) {
            return $this->query->with(['postDisasterReport', 'indicator'])->get();
        }

        return PostDisasterAssessment::with(['postDisasterReport', 'indicator'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Laporan Pasca Bencana',
            'Sektor',
            'Indikator',
            'Sub-Indikator',
            'Tipe',
            'Status',
            'Jumlah Komponen',
            'Bobot (%)',
            'Pengali',
            'Kuantitas',
            'Harga Satuan',
            'Durasi',
            'Satuan Waktu',
            'Nilai (Rp)',
            'Catatan',
            'Tanggal Dibuat',
        ];
    }

    /**
     * @param mixed $assessment
     * @return array
     */
    public function map($assessment): array
    {
        $this->rowNumber++;

        // Get sub-indicator names
        $subIndicatorNames = '-';
        if ($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids)) {
            $subIndicators = \App\Models\DamageSubIndicator::whereIn('id', $assessment->sub_indicator_ids)
                ->pluck('name')
                ->toArray();
            $subIndicatorNames = implode(', ', $subIndicators);
        }

        return [
            $this->rowNumber,
            $assessment->postDisasterReport?->report_title ?? '-',
            $assessment->postDisasterReport?->sector?->name ?? '-',
            $assessment->indicator?->component ?? '-',
            $subIndicatorNames,
            ucfirst($assessment->measurement_type),
            $assessment->is_checked ? 'Tercentang' : 'Tidak Tercentang',
            $assessment->component_count ?? '-',
            $assessment->damage_weight ?? '-',
            $assessment->damage_multiplier ?? '-',
            $assessment->quantity ?? '-',
            $assessment->unit_price ? 'Rp ' . number_format($assessment->unit_price, 0, ',', '.') : '-',
            $assessment->duration ?? '-',
            $assessment->duration_unit ?? '-',
            'Rp ' . number_format($assessment->value ?? 0, 0, ',', '.'),
            $assessment->notes ?? '-',
            $assessment->created_at ? $assessment->created_at->format('d M Y H:i') : '-',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the header row
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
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
            ],
        ];
    }
}
