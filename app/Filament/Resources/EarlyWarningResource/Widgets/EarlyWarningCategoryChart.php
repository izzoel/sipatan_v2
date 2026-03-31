<?php

namespace App\Filament\Resources\EarlyWarningResource\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\EarlyWarning;
use App\Models\DisasterCategory;

class EarlyWarningCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Peringatan Dini per Kategori';

    protected int | string | array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $categories = DisasterCategory::withCount('earlyWarnings')->get();

        $labels = [];
        $data = [];

        foreach ($categories as $category) {
            if ($category->early_warnings_count > 0) {
                $labels[] = $category->name;
                $data[] = $category->early_warnings_count;
            }
        }

        if (empty($data)) {
            $labels = ['Belum ada data'];
            $data = [1];
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Peringatan',
                    'data' => $data,
                    'backgroundColor' => [
                        '#F59E0B', // amber
                        '#EF4444', // red
                        '#3B82F6', // blue
                        '#10B981', // emerald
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
            'cutout' => '50%',
        ];
    }
}
