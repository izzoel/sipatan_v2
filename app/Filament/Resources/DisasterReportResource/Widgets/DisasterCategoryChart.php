<?php

namespace App\Filament\Resources\DisasterReportResource\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\DisasterCategory;
use App\Models\DisasterReport;

class DisasterCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Laporan per Kategori';

    protected int | string | array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $categories = DisasterCategory::withCount('disasterReports')->get();

        $labels = [];
        $data = [];
        $total = DisasterReport::count();

        foreach ($categories as $category) {
            if ($category->disaster_reports_count > 0) {
                $percentage = $total > 0 ? round(($category->disaster_reports_count / $total) * 100, 1) : 0;
                $labels[] = $category->name;
                $data[] = $category->disaster_reports_count;
            }
        }

        // Jika tidak ada data, tampilkan placeholder
        if (empty($data)) {
            $labels = ['Belum ada data'];
            $data = [1];
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Laporan',
                    'data' => $data,
                    'backgroundColor' => [
                        '#EF4444', // red
                        '#F59E0B', // amber
                        '#10B981', // emerald
                        '#3B82F6', // blue
                        '#8B5CF6', // violet
                        '#EC4899', // pink
                        '#06B6D4', // cyan
                        '#84CC16', // lime
                    ],
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'cutout' => '60%',
        ];
    }
}
