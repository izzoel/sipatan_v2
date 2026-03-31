<?php

namespace App\Filament\Resources\BannerResource\Pages;

use App\Filament\Resources\BannerResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewBanner extends ViewRecord
{
    protected static string $resource = BannerResource::class;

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
                Section::make('Detail Banner')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('image')
                                    ->label('Gambar Banner')
                                    ->formatStateUsing(fn ($state) => $state
                                        ? '<img src="' . asset('storage/' . $state) . '" style="max-width:100%;height:auto;border-radius:8px;object-fit:cover;">'
                                        : '<span class="text-gray-500">Tidak Ada Gambar</span>')
                                    ->html()
                                    ->columnSpanFull(),
                                TextEntry::make('name')
                                    ->label('Nama Banner'),
                                TextEntry::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->dateTime('d M Y H:i'),
                                TextEntry::make('updated_at')
                                    ->label('Diupdate Pada')
                                    ->dateTime('d M Y H:i'),
                            ]),
                    ]),
            ]);
    }
}
