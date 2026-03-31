<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogisticTransactionResource\Pages;
use App\Models\LogisticTransaction;
use App\Models\LogisticsItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LogisticTransactionResource extends Resource
{
    protected static ?string $model = LogisticTransaction::class;

    protected static ?string $navigationGroup = 'Manajemen Logistik';
    protected static ?string $label = 'Transaksi Logistik';
    protected static ?string $pluralLabel = 'Transaksi Logistik';
    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Transaksi')
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->options([
                                'in' => 'Stok Masuk (Penambahan)',
                                'out' => 'Stok Keluar (Pengurangan)',
                            ])
                            ->required()
                            ->live(onBlur: false)
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Force form to refresh when type changes
                                // This ensures the Repeater re-evaluates its addable() condition
                            })
                            ->label('Jenis Transaksi')
                            ->helperText(fn ($get) => $get('type') === 'in'
                                ? 'Transaksi masuk hanya bisa menginput 1 barang'
                                : 'Transaksi keluar bisa menginput multiple barang per KK'
                            ),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Barang Logistik')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship('items')
                            ->schema([
                                Forms\Components\Select::make('logistics_item_id')
                                    ->label('Barang Logistik')
                                    ->relationship('logisticsItem', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live(onBlur: true)
                                    ->distinct()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state) {
                                            $item = LogisticsItem::find($state);
                                            if ($item) {
                                                $set('current_stock_display', $item->current_stock . ' ' . $item->unit);
                                                $set('unit_price', $item->unit_price);

                                                // Calculate total price if quantity exists
                                                $quantity = $get('quantity');
                                                if ($quantity && $item->unit_price) {
                                                    $set('total_price', $quantity * $item->unit_price);
                                                }
                                            }
                                        }
                                    })
                                    ->columnSpan(2),

                                Forms\Components\Placeholder::make('current_stock_display')
                                    ->label('Stok Tersedia')
                                    ->content(fn ($get) => $get('current_stock_display') ?? '-')
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('quantity')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->label('Jumlah')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $unitPrice = $get('unit_price');
                                        if ($state && $unitPrice) {
                                            $set('total_price', $state * $unitPrice);
                                        }
                                    })
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('unit_price')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->label('Harga Per Satuan')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $quantity = $get('quantity');
                                        if ($state && $quantity) {
                                            $set('total_price', $state * $quantity);
                                        }
                                    })
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('total_price')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated()
                                    ->label('Total Harga')
                                    ->columnSpan(1),
                            ])
                            ->columns(6)
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(function (Forms\Get $get) {
                                $type = $get('../../type');
                                return $type === 'in' ? 1 : null;
                            })
                            ->addAction(
                                fn (Forms\Components\Actions\Action $action) => $action
                                    ->disabled(function (Forms\Get $get) {
                                        $type = $get('../../type');
                                        // Disable tombol jika type adalah 'in'
                                        // Enable tombol jika type adalah 'out'
                                        return $type === 'in';
                                    })
                            )
                            ->addActionLabel('Tambah Barang')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string =>
                                isset($state['logistics_item_id'])
                                    ? LogisticsItem::find($state['logistics_item_id'])?->name
                                    : 'Barang Baru'
                            )
                            ->reorderable(false)
                            ->required(),
                    ])
                    ->description(fn ($get) => $get('type') === 'out'
                        ? 'Untuk transaksi keluar, Anda dapat menambahkan lebih dari 1 barang per KK'
                        : 'Untuk transaksi masuk, hanya dapat menginput 1 barang'
                    ),

                Forms\Components\Section::make('Informasi Referensi')
                    ->schema([
                        Forms\Components\Select::make('reference_type')
                            ->options([
                                'post_disaster_report' => 'Laporan Pasca Bencana',
                                'disaster_report' => 'Laporan Bencana',
                                'donation' => 'Donasi',
                            ])
                            ->label('Jenis Referensi'),

                        Forms\Components\TextInput::make('reference_id')
                            ->maxLength(255)
                            ->label('ID Referensi')
                            ->helperText('Dapat berisi angka, huruf, atau karakter'),

                        Forms\Components\Textarea::make('note')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->label('Catatan Transaksi'),

                        Forms\Components\FileUpload::make('proof_images')
                            ->multiple()
                            ->image()
                            ->directory('logistics/transactions')
                            ->disk('public')
                            ->maxSize(5120)
                            ->label('Gambar Bukti')
                            ->helperText(fn ($operation) => $operation === 'edit'
                                ? 'Upload gambar bukti BARU jika ingin mengganti gambar yang lama. Gambar lama akan diganti dengan yang baru (maks 5MB per gambar)'
                                : 'Upload gambar bukti transaksi (maks 5MB per gambar)')
                            ->columnSpanFull()
                            ->afterStateHydrated(function ($component, $state, $operation) {
                                // For edit mode, always clear existing files
                                // User must re-upload if they want to keep or change images
                                if ($operation === 'edit') {
                                    $component->state([]);
                                }
                            })
                            ->dehydrated(fn ($state) => filled($state))
                            ->saveRelationshipsUsing(null)
                            ->reactive(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Informasi Penerima (Untuk Transaksi Keluar)')
                    ->schema([
                        Forms\Components\FileUpload::make('foto_ktp')
                            ->label('Foto KTP Penerima')
                            ->image()
                            ->directory('images/ktp-penerima-logistik')
                            ->disk('public')
                            ->maxSize(2048)
                            ->helperText(fn ($operation) => $operation === 'edit'
                                ? 'Upload foto KTP BARU jika ingin mengganti foto yang lama (maks 2MB)'
                                : 'Upload foto KTP penerima logistik (maks 2MB)')
                            ->afterStateHydrated(function ($component, $state, $operation) {
                                // For edit mode, always clear existing file
                                if ($operation === 'edit') {
                                    $component->state(null);
                                }
                            })
                            ->dehydrated(fn ($state) => filled($state))
                            ->reactive(),

                        Forms\Components\TextInput::make('nik')
                            ->label('NIK Penerima')
                            ->maxLength(16)
                            ->length(16)
                            ->numeric()
                            ->helperText('Nomor Induk Kependudukan (16 digit)'),

                        Forms\Components\Textarea::make('alamat_lengkap')
                            ->label('Alamat Lengkap Penerima')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('no_hp')
                            ->label('No HP/WhatsApp Penerima')
                            ->tel()
                            ->maxLength(15)
                            ->helperText('Nomor telepon/WhatsApp penerima'),
                    ])
                    ->columns(2)
                    ->hidden(fn (callable $get) => $get('type') !== 'out')
                    ->description('Informasi ini wajib diisi untuk transaksi keluar guna mengidentifikasi penerima logistik'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'success' => 'in',
                        'danger' => 'out',
                    ])
                    ->icons([
                        'heroicon-o-arrow-down-tray' => 'in',
                        'heroicon-o-arrow-up-tray' => 'out',
                    ])
                    ->label('Jenis')
                    ->formatStateUsing(fn ($state) => $state === 'in' ? 'MASUK' : 'KELUAR'),

                Tables\Columns\TextColumn::make('items_summary')
                    ->label('Barang')
                    ->getStateUsing(function ($record) {
                        $items = $record->items;
                        if ($items->count() === 0) {
                            // For old data that doesn't have items yet
                            return $record->logisticsItem ? $record->logisticsItem->name : '-';
                        } elseif ($items->count() === 1) {
                            return $items->first()->logisticsItem->name;
                        } else {
                            return $items->count() . ' barang';
                        }
                    })
                    ->searchable(query: function ($query, $search) {
                        return $query->whereHas('items.logisticsItem', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                    }),

                Tables\Columns\TextColumn::make('total_items_count')
                    ->label('Jumlah Item')
                    ->getStateUsing(fn ($record) => $record->items->count() ?: ($record->quantity ? 1 : 0))
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('total_quantity')
                    ->label('Total Qty')
                    ->getStateUsing(function ($record) {
                        $total = $record->items->sum('quantity');
                        return $total ?: ($record->quantity ?? 0);
                    }),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Harga')
                    ->money('IDR')
                    ->getStateUsing(function ($record) {
                        $total = $record->items->sum('total_price');
                        return $total ?: ($record->total_price ?? 0);
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK Penerima')
                    ->toggleable()
                    ->toggledHiddenByDefault()
                    ->searchable(),

                Tables\Columns\TextColumn::make('reference_type')
                    ->badge()
                    ->label('Referensi')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->toggleable()
                    ->toggledHiddenByDefault(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->label('Tanggal'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'in' => 'Stok Masuk',
                        'out' => 'Stok Keluar',
                    ]),

                Tables\Filters\SelectFilter::make('reference_type')
                    ->options([
                        'post_disaster_report' => 'Laporan Pasca Bencana',
                        'disaster_report' => 'Laporan Bencana',
                        'donation' => 'Donasi',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                Tables\Actions\Action::make('export_all_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->url(fn () => route('logistic-transactions.export.excel'))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('export_all_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document')
                    ->color('danger')
                    ->url(fn () => route('logistic-transactions.export.pdf'))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('export_all_word')
                    ->label('Export Word')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->url(fn () => route('logistic-transactions.export.word'))
                    ->openUrlInNewTab(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Transaksi Logistik')
                    ->modalDescription('Apakah Anda yakin ingin menghapus transaksi ini? Stok barang akan dikembalikan sesuai dengan transaksi.')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->before(function ($record) {
                        DB::beginTransaction();
                        try {
                            // Reverse stock changes before deleting
                            foreach ($record->items as $item) {
                                $logisticsItem = LogisticsItem::lockForUpdate()->find($item->logistics_item_id);

                                if ($logisticsItem) {
                                    // Reverse the stock changes
                                    if ($record->type === 'in') {
                                        // If it was stock in, subtract it back
                                        $logisticsItem->current_stock -= $item->quantity;
                                    } else {
                                        // If it was stock out, add it back
                                        $logisticsItem->current_stock += $item->quantity;
                                    }

                                    $logisticsItem->updated_by = auth()->id();
                                    $logisticsItem->save();
                                }
                            }

                            // Delete proof images from storage
                            if ($record->proof_images) {
                                $images = is_string($record->proof_images)
                                    ? json_decode($record->proof_images, true)
                                    : $record->proof_images;

                                if (is_array($images)) {
                                    foreach ($images as $image) {
                                        if (Storage::disk('public')->exists($image)) {
                                            Storage::disk('public')->delete($image);
                                        }
                                    }
                                }
                            }

                            // Delete foto_ktp if exists
                            if ($record->foto_ktp && Storage::disk('public')->exists($record->foto_ktp)) {
                                Storage::disk('public')->delete($record->foto_ktp);
                            }

                            DB::commit();
                        } catch (\Exception $e) {
                            DB::rollBack();
                            throw $e;
                        }
                    }),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('export_pdf')
                        ->label('Export PDF')
                        ->icon('heroicon-o-document')
                        ->color('danger')
                        ->url(fn ($record) => route('logistic-transactions.export.pdf', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('export_excel')
                        ->label('Export Excel')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('success')
                        ->url(fn ($record) => route('logistic-transactions.export.excel', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('export_word')
                        ->label('Export Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->url(fn ($record) => route('logistic-transactions.export.word', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                ])->label('Export')->icon('heroicon-o-arrow-down-tray'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Transaksi Logistik Terpilih')
                        ->modalDescription('Apakah Anda yakin ingin menghapus semua transaksi yang dipilih? Stok barang akan dikembalikan sesuai dengan setiap transaksi.')
                        ->modalSubmitActionLabel('Ya, Hapus Semua')
                        ->before(function ($records) {
                            DB::beginTransaction();
                            try {
                                foreach ($records as $record) {
                                    // Reverse stock changes before deleting
                                    foreach ($record->items as $item) {
                                        $logisticsItem = LogisticsItem::lockForUpdate()->find($item->logistics_item_id);

                                        if ($logisticsItem) {
                                            // Reverse the stock changes
                                            if ($record->type === 'in') {
                                                // If it was stock in, subtract it back
                                                $logisticsItem->current_stock -= $item->quantity;
                                            } else {
                                                // If it was stock out, add it back
                                                $logisticsItem->current_stock += $item->quantity;
                                            }

                                            $logisticsItem->updated_by = auth()->id();
                                            $logisticsItem->save();
                                        }
                                    }

                                    // Delete proof images from storage
                                    if ($record->proof_images) {
                                        $images = is_string($record->proof_images)
                                            ? json_decode($record->proof_images, true)
                                            : $record->proof_images;

                                        if (is_array($images)) {
                                            foreach ($images as $image) {
                                                if (Storage::disk('public')->exists($image)) {
                                                    Storage::disk('public')->delete($image);
                                                }
                                            }
                                        }
                                    }

                                    // Delete foto_ktp if exists
                                    if ($record->foto_ktp && Storage::disk('public')->exists($record->foto_ktp)) {
                                        Storage::disk('public')->delete($record->foto_ktp);
                                    }
                                }

                                DB::commit();
                            } catch (\Exception $e) {
                                DB::rollBack();
                                throw $e;
                            }
                        }),
                    Tables\Actions\BulkAction::make('export_selected_pdf')
                        ->label('Export PDF')
                        ->icon('heroicon-o-document')
                        ->color('danger')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect(route('logistic-transactions.export.pdf', ['ids' => $ids]));
                        }),
                    Tables\Actions\BulkAction::make('export_selected_excel')
                        ->label('Export Excel')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('success')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect(route('logistic-transactions.export.excel', ['ids' => $ids]));
                        }),
                    Tables\Actions\BulkAction::make('export_selected_word')
                        ->label('Export Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect(route('logistic-transactions.export.word', ['ids' => $ids]));
                        }),
                ])->label('Aksi Terpilih'),
            ]);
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
            'index' => Pages\ListLogisticTransactions::route('/'),
            'create' => Pages\CreateLogisticTransaction::route('/create'),
            'edit' => Pages\EditLogisticTransaction::route('/{record}/edit'),
            'view' => Pages\ViewLogisticTransaction::route('/{record}'),
        ];
    }
}
