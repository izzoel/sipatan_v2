<?php

namespace App\Filament\Resources\CompanyProfileResource\Pages;

use App\Filament\Resources\CompanyProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewCompanyProfile extends ViewRecord
{
    protected static string $resource = CompanyProfileResource::class;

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
                Section::make('Detail Profil Instansi')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('logo')
                                    ->label('Logo Instansi')
                                    ->formatStateUsing(fn ($state) => $state
                                        ? '<img src="' . asset('storage/' . $state) . '" style="width:150px;height:150px;border-radius:50%;object-fit:cover;">'
                                        : '<span class="text-gray-500">Tidak Ada Logo</span>')
                                    ->html(),
                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->label('Nama Instansi')
                                            ->weight('bold'),
                                        TextEntry::make('email')
                                            ->label('Email')
                                            ->icon('heroicon-o-envelope'),
                                        TextEntry::make('phone')
                                            ->label('No. Telepon')
                                            ->icon('heroicon-o-phone'),
                                        TextEntry::make('website')
                                            ->label('Website')
                                            ->icon('heroicon-o-globe-alt')
                                            ->url(fn ($state) => $state)
                                            ->openUrlInNewTab(),
                                    ])
                                    ->columnSpan(2),
                            ]),
                    ]),
                Section::make('Lokasi')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('address')
                                    ->label('Alamat')
                                    ->icon('heroicon-o-map-pin')
                                    ->columnSpanFull(),
                                TextEntry::make('latitude')
                                    ->label('Latitude'),
                                TextEntry::make('longitude')
                                    ->label('Longitude'),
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
