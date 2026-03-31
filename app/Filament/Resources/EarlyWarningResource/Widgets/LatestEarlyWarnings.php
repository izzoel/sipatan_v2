<?php

namespace App\Filament\Resources\EarlyWarningResource\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\EarlyWarning;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class LatestEarlyWarnings extends BaseWidget
{
    protected static ?string $heading = 'Peringatan Dini Terbaru';

    protected int | string | array $columnSpan = 2;

    protected static ?string $pollingInterval = '30s';

    protected function getTableQuery(): Builder
    {
        return EarlyWarning::query()
            ->with(['disasterCategory', 'subdistricts'])
            ->latest()
            ->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('title')
                ->label('Judul')
                ->limit(30)
                ->tooltip(fn ($record) => $record->title)
                ->searchable(),

            TextColumn::make('disasterCategory.name')
                ->label('Kategori')
                ->badge()
                ->color('warning'),

            TextColumn::make('disaster_forecast_date')
                ->label('Tanggal Prakiraan')
                ->date('d M Y')
                ->sortable(),

            TextColumn::make('subdistricts.name')
                ->label('Kecamatan')
                ->badge()
                ->color('info')
                ->limit(30),

            TextColumn::make('created_at')
                ->label('Dibuat')
                ->since()
                ->sortable(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view')
                ->label('Lihat')
                ->icon('heroicon-o-eye')
                ->url(fn ($record) => route('filament.admin.resources.early-warnings.view', $record)),
        ];
    }
}
