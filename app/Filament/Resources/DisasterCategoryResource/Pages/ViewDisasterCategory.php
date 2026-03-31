<?php

namespace App\Filament\Resources\DisasterCategoryResource\Pages;

use App\Filament\Resources\DisasterCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewDisasterCategory extends ViewRecord
{
    protected static string $resource = DisasterCategoryResource::class;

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
                Section::make('Detail Kategori Bencana')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('image')
                                    ->label('Gambar')
                                    ->formatStateUsing(fn ($state) => $state
                                        ? '<img src="' . asset('storage/' . $state) . '" style="width:150px;height:150px;border-radius:8px;object-fit:cover;">'
                                        : '<span class="text-gray-500">Tidak Ada Gambar</span>')
                                    ->html(),
                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->label('Nama Kategori')
                                            ->weight('bold')
                                            ->size('lg'),
                                        TextEntry::make('description')
                                            ->label('Deskripsi')
                                            ->prose(),
                                    ])
                                    ->columnSpan(2),
                            ]),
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
