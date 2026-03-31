<?php

namespace App\Filament\Resources\DisasterReportResource\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\DisasterReport;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class LatestDisasterReports extends BaseWidget
{
    protected static ?string $heading = 'Laporan Bencana Terbaru';

    protected int | string | array $columnSpan = 2;

    protected static ?string $pollingInterval = '30s';

    protected function getTableQuery(): Builder
    {
        return DisasterReport::query()->with(['category', 'user'])->latest()->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('title')
                ->label('Judul')
                ->limit(30)
                ->tooltip(fn ($record) => $record->title)
                ->searchable(),

            TextColumn::make('category.name')
                ->label('Kategori')
                ->badge()
                ->color('danger'),

            TextColumn::make('location_name')
                ->label('Lokasi')
                ->limit(20)
                ->tooltip(fn ($record) => $record->location_name),

            TextColumn::make('status')
                ->label('Status')
                ->badge()
                ->color(fn ($state) => match ($state) {
                    'sent' => 'gray',
                    'otw' => 'info',
                    'process' => 'warning',
                    'accepted' => 'success',
                    'finish' => 'success',
                    default => 'secondary',
                })
                ->formatStateUsing(fn ($state) => match ($state) {
                    'sent' => 'Terkirim',
                    'otw' => 'OTW',
                    'process' => 'Proses',
                    'accepted' => 'Diterima',
                    'finish' => 'Selesai',
                    default => ucfirst($state),
                }),

            TextColumn::make('created_at')
                ->label('Waktu')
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
                ->url(fn ($record) => route('filament.admin.resources.disaster-reports.view', $record)),
        ];
    }
}
