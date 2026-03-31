<?php

namespace App\Filament\Resources\EarlyWarningResource\Pages;

use App\Filament\Resources\EarlyWarningResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewEarlyWarning extends ViewRecord
{
    protected static string $resource = EarlyWarningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Detail Peringatan Dini')
                    ->schema([
                        TextEntry::make('image')
                            ->label('Gambar')
                            ->formatStateUsing(fn ($state) => $state
                                ? '<img src="' . asset('storage/' . $state) . '" style="max-width:100%;height:auto;max-height:300px;border-radius:8px;object-fit:cover;">'
                                : '<span class="text-gray-500">Tidak Ada Gambar</span>')
                            ->html()
                            ->columnSpanFull(),
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('title')
                                    ->label('Judul')
                                    ->weight('bold')
                                    ->size('lg')
                                    ->columnSpanFull(),
                                TextEntry::make('disasterCategory.name')
                                    ->label('Kategori Bencana')
                                    ->badge()
                                    ->color('danger'),
                                TextEntry::make('disaster_forecast_date')
                                    ->label('Tanggal Prakiraan')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-calendar'),
                            ]),
                    ]),
                Section::make('Wilayah Terdampak')
                    ->schema([
                        TextEntry::make('subdistricts.name')
                            ->label('Kecamatan')
                            ->badge()
                            ->color('warning')
                            ->separator(', '),
                    ]),
                Section::make('Deskripsi')
                    ->schema([
                        TextEntry::make('description')
                            ->label('')
                            ->prose()
                            ->columnSpanFull(),
                    ]),
                Section::make('Informasi Waktu')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->dateTime('d M Y H:i'),
                                TextEntry::make('updated_at')
                                    ->label('Diupdate Pada')
                                    ->dateTime('d M Y H:i'),
                            ]),
                    ])
                    ->collapsed(),
            ]);
    }
}
