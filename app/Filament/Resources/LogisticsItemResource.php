<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogisticsItemResource\Pages;
use App\Models\LogisticsItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LogisticsItemResource extends Resource
{
    protected static ?string $model = LogisticsItem::class;

    protected static ?string $navigationGroup = 'Manajemen Logistik';
    protected static ?string $label = 'Barang Logistik';
    protected static ?string $pluralLabel = 'Barang Logistik';
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Barang')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->label('Kode Barang')
                            ->placeholder('Contoh: LOG-001'),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('Nama Barang')
                            ->placeholder('Contoh: Air Mineral'),

                        Forms\Components\TextInput::make('unit')
                            ->required()
                            ->maxLength(50)
                            ->label('Satuan')
                            ->placeholder('Contoh: dus, pcs, box'),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Deskripsi'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Informasi Stok')
                    ->schema([
                        Forms\Components\TextInput::make('initial_stock')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->label('Stok Awal'),

                        Forms\Components\TextInput::make('current_stock')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(false)
                            ->label('Stok Saat Ini')
                            ->helperText('Diupdate otomatis via transaksi'),

                        Forms\Components\TextInput::make('min_stock')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->label('Batas Minimum Stok')
                            ->helperText('Alert ketika stok dibawah batas ini'),

                        Forms\Components\DatePicker::make('expired_date')
                            ->label('Tanggal Kadaluarsa')
                            ->helperText('Kosongkan jika barang tidak ada kadaluarsa'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->label('Kode'),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Barang'),

                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan')
                    ->badge(),

                Tables\Columns\TextColumn::make('current_stock')
                    ->numeric()
                    ->sortable()
                    ->label('Stok Saat Ini')
                    ->color(fn ($record) => $record->isLowStock() ? 'danger' : 'success')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('min_stock')
                    ->numeric()
                    ->sortable()
                    ->toggleable()
                    ->label('Stok Minimum'),

                Tables\Columns\TextColumn::make('expired_date')
                    ->date()
                    ->sortable()
                    ->label('Tanggal Kadaluarsa')
                    ->color(fn ($record) => $record && $record->isExpired() ? 'danger' : ($record && $record->isExpiringSoon() ? 'warning' : 'gray'))
                    ->badge(fn ($record) => $record && ($record->isExpired() || $record->isExpiringSoon())),

                Tables\Columns\IconColumn::make('stock_status')
                    ->label('Status')
                    ->icon(fn ($record) => match(true) {
                        $record->isExpired() => 'heroicon-o-x-circle',
                        $record->isLowStock() => 'heroicon-o-exclamation-triangle',
                        $record->isExpiringSoon() => 'heroicon-o-clock',
                        default => 'heroicon-o-check-circle'
                    })
                    ->color(fn ($record) => match(true) {
                        $record->isExpired() => 'danger',
                        $record->isLowStock() => 'danger',
                        $record->isExpiringSoon() => 'warning',
                        default => 'success'
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('stock_status')
                    ->options([
                        'low' => 'Low Stock',
                        'expired' => 'Expired',
                        'expiring_soon' => 'Expiring Soon',
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query->when(
                            $data['value'] === 'low',
                            fn ($q) => $q->whereColumn('current_stock', '<=', 'min_stock')
                        )->when(
                            $data['value'] === 'expired',
                            fn ($q) => $q->where('expired_date', '<', now())
                        )->when(
                            $data['value'] === 'expiring_soon',
                            fn ($q) => $q->whereBetween('expired_date', [now(), now()->addDays(30)])
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\Action::make('view_transactions')
                        ->label('Lihat Transaksi')
                        ->icon('heroicon-o-list-bullet')
                        ->url(fn ($record) => route('filament.admin.resources.logistic-transactions.index', ['logistics_item_id' => $record->id]))
                        ->color('info'),

                    // Export Actions
                    Tables\Actions\Action::make('export_pdf')
                        ->label('Ekspor PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->url(fn ($record) => route('logistics-items.export.pdf', ['ids' => $record->id]))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('export_excel')
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->url(fn ($record) => route('logistics-items.export.excel', ['ids' => $record->id]))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('export_word')
                        ->label('Ekspor Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->url(fn ($record) => route('logistics-items.export.word', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    // Bulk Export Actions
                    Tables\Actions\BulkAction::make('export_pdf')
                        ->label('Ekspor PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('logistics-items.export.pdf', ['ids' => $ids]);
                        }),

                    Tables\Actions\BulkAction::make('export_excel')
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('logistics-items.export.excel', ['ids' => $ids]);
                        }),

                    Tables\Actions\BulkAction::make('export_word')
                        ->label('Ekspor Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('logistics-items.export.word', ['ids' => $ids]);
                        }),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_all_pdf')
                    ->label('Ekspor Semua ke PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(route('logistics-items.export.pdf'))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export_all_excel')
                    ->label('Ekspor Semua ke Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->url(route('logistics-items.export.excel'))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export_all_word')
                    ->label('Ekspor Semua ke Word')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->url(route('logistics-items.export.word'))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLogisticsItems::route('/'),
            'create' => Pages\CreateLogisticsItem::route('/create'),
            'edit' => Pages\EditLogisticsItem::route('/{record}/edit'),
            'view' => Pages\ViewLogisticsItem::route('/{record}'),
        ];
    }
}
