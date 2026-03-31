<?php

namespace App\Filament\Resources\ImportantContactResource\Pages;

use App\Filament\Resources\ImportantContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewImportantContact extends ViewRecord
{
    protected static string $resource = ImportantContactResource::class;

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
                Section::make('Detail Kontak Penting')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('icon')
                                    ->label('Icon')
                                    ->formatStateUsing(fn ($state) => $state
                                        ? '<img src="' . asset('storage/' . $state) . '" style="width:100px;height:100px;border-radius:50%;object-fit:cover;">'
                                        : '<span class="text-gray-500">Tidak Ada Icon</span>')
                                    ->html(),
                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->label('Nama')
                                            ->weight('bold')
                                            ->size('lg'),
                                        TextEntry::make('phone')
                                            ->label('Telepon')
                                            ->icon('heroicon-o-phone')
                                            ->size('lg')
                                            ->copyable()
                                            ->copyMessage('Nomor telepon disalin!'),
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
