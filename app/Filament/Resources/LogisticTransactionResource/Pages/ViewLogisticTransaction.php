<?php

namespace App\Filament\Resources\LogisticTransactionResource\Pages;

use App\Filament\Resources\LogisticTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\ImageEntry;

class ViewLogisticTransaction extends ViewRecord
{
    protected static string $resource = LogisticTransactionResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load necessary relationships
        $this->record->load(['items.logisticsItem', 'creator']);

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->icon('heroicon-o-pencil')
                ->color('warning'),
            Actions\DeleteAction::make()
                ->icon('heroicon-o-trash')
                ->color('danger'),
            Actions\Action::make('export_pdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document')
                ->color('danger')
                ->url(fn () => route('logistic-transactions.export.pdf', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
            Actions\Action::make('export_excel')
                ->label('Export Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->url(fn () => route('logistic-transactions.export.excel', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
            Actions\Action::make('export_word')
                ->label('Export Word')
                ->icon('heroicon-o-document-text')
                ->color('info')
                ->url(fn () => route('logistic-transactions.export.word', ['ids' => $this->record->id]))
                ->openUrlInNewTab(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Transaksi')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('id')
                                    ->label('ID Transaksi')
                                    ->badge()
                                    ->color('info'),
                                TextEntry::make('type')
                                    ->label('Jenis Transaksi')
                                    ->badge()
                                    ->color(fn ($state) => $state === 'in' ? 'success' : 'danger')
                                    ->formatStateUsing(fn ($state) => $state === 'in' ? 'STOK MASUK' : 'STOK KELUAR')
                                    ->icon(fn ($state) => $state === 'in' ? 'heroicon-o-arrow-down-tray' : 'heroicon-o-arrow-up-tray'),
                                TextEntry::make('created_at')
                                    ->label('Tanggal Transaksi')
                                    ->dateTime('d M Y H:i')
                                    ->icon('heroicon-o-calendar'),
                            ]),
                    ])
                    ->columns(1),

                Section::make('Detail Barang Logistik')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->schema([
                                Grid::make(4)
                                    ->schema([
                                        TextEntry::make('logisticsItem.name')
                                            ->label('Nama Barang')
                                            ->weight('bold')
                                            ->icon('heroicon-o-cube')
                                            ->columnSpan(2),
                                        TextEntry::make('quantity')
                                            ->label('Jumlah')
                                            ->suffix(fn ($record) => ' ' . $record->logisticsItem->unit)
                                            ->badge()
                                            ->color('info'),
                                        TextEntry::make('total_price')
                                            ->label('Total Harga')
                                            ->money('IDR')
                                            ->weight('bold'),
                                    ]),
                                Grid::make(2)
                                    ->schema([
                                        TextEntry::make('unit_price')
                                            ->label('Harga Per Satuan')
                                            ->money('IDR'),
                                        TextEntry::make('logisticsItem.current_stock')
                                            ->label('Stok Saat Ini')
                                            ->suffix(fn ($record) => ' ' . $record->logisticsItem->unit)
                                            ->badge()
                                            ->color('success'),
                                    ]),
                            ])
                            ->contained(true)
                            ->columns(1),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('items_count')
                                    ->label('Total Item')
                                    ->getStateUsing(fn ($record) => $record->items->count() . ' item')
                                    ->badge()
                                    ->color('info'),
                                TextEntry::make('total_amount')
                                    ->label('Total Harga Keseluruhan')
                                    ->getStateUsing(fn ($record) => 'Rp ' . number_format($record->items->sum('total_price'), 0, ',', '.'))
                                    ->weight('bold')
                                    ->color('success'),
                            ]),
                    ]),

                Section::make('Informasi Referensi')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('reference_type')
                                    ->label('Jenis Referensi')
                                    ->badge()
                                    ->formatStateUsing(fn ($state) => match($state) {
                                        'post_disaster_report' => 'Laporan Pasca Bencana',
                                        'disaster_report' => 'Laporan Bencana',
                                        'donation' => 'Donasi',
                                        default => '-'
                                    })
                                    ->placeholder('-'),
                                TextEntry::make('reference_id')
                                    ->label('ID Referensi')
                                    ->icon('heroicon-o-hashtag')
                                    ->placeholder('-'),
                                TextEntry::make('creator.name')
                                    ->label('Dibuat Oleh')
                                    ->icon('heroicon-o-user')
                                    ->placeholder('-'),
                            ]),
                        TextEntry::make('note')
                            ->label('Catatan Transaksi')
                            ->columnSpanFull()
                            ->placeholder('Tidak ada catatan'),
                    ])
                    ->collapsed()
                    ->collapsible(),

                Section::make('Informasi Penerima (Transaksi Keluar)')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('foto_ktp')
                                    ->label('Foto KTP Penerima')
                                    ->getStateUsing(function ($record) {
                                        if (!$record->foto_ktp) {
                                            return '<div style="padding: 2rem; text-align: center; background: #f3f4f6; border-radius: 8px;"><span class="text-gray-500">Tidak ada foto KTP</span></div>';
                                        }

                                        $url = asset('storage/' . $record->foto_ktp);
                                        return '<div style="text-align: center;">
                                                    <img src="' . $url . '"
                                                         style="max-width: 100%; height: auto; max-height: 400px; border-radius: 8px; cursor: pointer; border: 2px solid #e5e7eb;"
                                                         onclick="window.open(\'' . $url . '\', \'_blank\')"
                                                         alt="Foto KTP">
                                                </div>';
                                    })
                                    ->html()
                                    ->columnSpanFull(),
                                TextEntry::make('nik')
                                    ->label('NIK Penerima')
                                    ->icon('heroicon-o-identification')
                                    ->placeholder('-'),
                                TextEntry::make('no_hp')
                                    ->label('No HP/WhatsApp')
                                    ->icon('heroicon-o-phone')
                                    ->placeholder('-'),
                                TextEntry::make('alamat_lengkap')
                                    ->label('Alamat Lengkap')
                                    ->icon('heroicon-o-map-pin')
                                    ->columnSpanFull()
                                    ->placeholder('-'),
                            ]),
                    ])
                    ->visible(fn () => $this->record->type === 'out')
                    ->collapsed()
                    ->collapsible(),

                Section::make('Bukti Transaksi')
                    ->schema([
                        TextEntry::make('proof_images')
                            ->label('Gambar Bukti')
                            ->getStateUsing(function ($record) {
                                if (!$record->proof_images) {
                                    return '<span class="text-gray-500">Tidak ada bukti gambar</span>';
                                }

                                $images = is_string($record->proof_images)
                                    ? json_decode($record->proof_images, true)
                                    : $record->proof_images;

                                if (!is_array($images) || empty($images)) {
                                    return '<span class="text-gray-500">Tidak ada bukti gambar</span>';
                                }

                                $html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">';
                                foreach ($images as $image) {
                                    $url = asset('storage/' . $image);
                                    $html .= '<div style="position: relative; border-radius: 8px; overflow: hidden; border: 2px solid #e5e7eb;">';
                                    $html .= '<img src="' . $url . '" style="width: 100%; height: 200px; object-fit: cover; cursor: pointer;" onclick="window.open(\'' . $url . '\', \'_blank\')">';
                                    $html .= '</div>';
                                }
                                $html .= '</div>';

                                return $html;
                            })
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->collapsed()
                    ->collapsible(),

                Section::make('Informasi Waktu')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->dateTime('d M Y H:i:s')
                                    ->icon('heroicon-o-calendar'),
                                TextEntry::make('updated_at')
                                    ->label('Diupdate Pada')
                                    ->dateTime('d M Y H:i:s')
                                    ->icon('heroicon-o-calendar'),
                            ]),
                    ])
                    ->collapsed()
                    ->collapsible(),
            ]);
    }
}
