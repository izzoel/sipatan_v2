<?php

namespace App\Filament\Resources\DisasterNewsResource\Pages;

use App\Filament\Resources\DisasterNewsResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewDisasterNews extends ViewRecord
{
    protected static string $resource = DisasterNewsResource::class;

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
                Section::make('Detail Berita Bencana')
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
                                TextEntry::make('disaster_date')
                                    ->label('Tanggal Bencana')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-calendar'),
                                TextEntry::make('disaster_location')
                                    ->label('Lokasi Bencana')
                                    ->icon('heroicon-o-map-pin'),
                                TextEntry::make('news_source')
                                    ->label('Sumber Berita')
                                    ->icon('heroicon-o-link')
                                    ->columnSpanFull(),
                            ]),
                    ]),
                Section::make('Konten Berita')
                    ->schema([
                        TextEntry::make('sub_description')
                            ->label('Sub Deskripsi')
                            ->prose(),
                        TextEntry::make('description')
                            ->label('Deskripsi')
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
