<?php

namespace App\Filament\Resources\DisasterReportResource\Pages;

use App\Filament\Resources\DisasterReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewDisasterReport extends ViewRecord
{
    protected static string $resource = DisasterReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('export_pdf')
                ->label('Ekspor PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->url(fn () => route('disaster-reports.export.pdf', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
            Actions\Action::make('export_excel')
                ->label('Ekspor Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->url(fn () => route('disaster-reports.export.excel', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Detail Laporan Bencana')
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
                                TextEntry::make('category.name')
                                    ->label('Kategori Bencana')
                                    ->badge()
                                    ->color('danger'),
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn ($state) => match ($state) {
                                        'sent' => 'gray',
                                        'otw' => 'info',
                                        'process' => 'warning',
                                        'accepted' => 'success',
                                        'finish' => 'primary',
                                        default => 'secondary',
                                    })
                                    ->formatStateUsing(fn ($state) => match ($state) {
                                        'sent' => 'Terkirim',
                                        'otw' => 'Dalam Perjalanan',
                                        'process' => 'Dalam Proses',
                                        'accepted' => 'Diterima',
                                        'finish' => 'Selesai',
                                        default => ucfirst($state),
                                    }),
                            ]),
                    ]),
                Section::make('Informasi Pelapor')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Nama Pelapor')
                                    ->icon('heroicon-o-user')
                                    ->default('Tidak Ada'),
                                TextEntry::make('admin.name')
                                    ->label('Nama Admin')
                                    ->icon('heroicon-o-user-circle')
                                    ->default('Tidak Ada'),
                                TextEntry::make('tim.name')
                                    ->label('Nama Tim')
                                    ->icon('heroicon-o-user-group')
                                    ->default('Tidak Ada'),
                            ]),
                    ]),
                Section::make('Lokasi Bencana')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('location_name')
                                    ->label('Nama Lokasi')
                                    ->icon('heroicon-o-map-pin')
                                    ->columnSpanFull(),
                                TextEntry::make('latlong')
                                    ->label('Koordinat (Lat, Long)')
                                    ->icon('heroicon-o-map'),
                                TextEntry::make('distance')
                                    ->label('Jarak dari BPBD')
                                    ->suffix(' KM')
                                    ->icon('heroicon-o-arrow-trending-up'),
                            ]),
                    ]),
                Section::make('Deskripsi')
                    ->schema([
                        TextEntry::make('description')
                            ->label('')
                            ->prose()
                            ->columnSpanFull(),
                    ]),
                Section::make('Informasi Tambahan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('source')
                                    ->label('Sumber Laporan')
                                    ->badge()
                                    ->color(fn ($state) => match ($state) {
                                        'aplikasi' => 'success',
                                        'whatsapp' => 'info',
                                        'telegram' => 'primary',
                                        'telepon' => 'warning',
                                        default => 'gray',
                                    })
                                    ->default('Tidak Ada'),
                                TextEntry::make('created_at')
                                    ->label('Dilaporkan Pada')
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
