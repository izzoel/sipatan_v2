<?php

namespace App\Filament\Resources\EarlyWarningResource\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\EarlyWarning;
use App\Models\Subdistrict;

class EarlyWarningSubdistrictChart extends ChartWidget
{
    protected static ?string $heading = 'Sebaran Peringatan per Kecamatan';

    protected int|string|array $columnSpan = 2;

    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $subdistricts = Subdistrict::all();

        $labels = [];
        $data = [];

        foreach ($subdistricts as $subdistrict) {
            $count = $subdistrict->earlyWarnings()->count();
            if ($count > 0) {
                $labels[] = $subdistrict->name;
                $data[] = $count;
            }
        }

        if (empty($data)) {
            $labels = ['Belum ada data'];
            $data = [0];
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Peringatan',
                    'data' => $data,
                    'backgroundColor' => '#F59E0B',
                    'borderColor' => '#D97706',
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
