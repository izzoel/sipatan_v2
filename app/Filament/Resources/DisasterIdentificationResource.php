<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisasterIdentificationResource\Pages;
use App\Models\DisasterIdentification;
use App\Models\DisasterReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Support\RawJs;

class DisasterIdentificationResource extends Resource
{
    protected static ?string $model = DisasterIdentification::class;

    protected static ?string $navigationGroup = 'Manajemen Bencana';
    protected static ?string $label = 'Identifikasi Bencana';
    protected static ?string $pluralLabel = 'Identifikasi Bencana';
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\Select::make('disaster_report_id')
                            ->label('Laporan Bencana')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->options(function ($record) {
                                // Get disaster reports that don't have identifications yet
                                // Exclude current record's disaster_report_id when editing
                                $query = DisasterReport::query()
                                    ->whereDoesntHave('disasterIdentifications', function ($q) use ($record) {
                                        if ($record) {
                                            $q->where('id', '!=', $record->id);
                                        }
                                    });

                                return $query->pluck('title', 'id');
                            })
                            ->reactive()
                            ->afterStateUpdated(function (Set $set, $state) {
                                if ($state) {
                                    $report = DisasterReport::find($state);
                                    if ($report) {
                                        // Auto-fill location name, latitude, longitude
                                        $set('location_name', $report->location_name);
                                        $set('latitude', $report->latitude);
                                        $set('longitude', $report->longitude);
                                    }
                                }
                            }),

                        Forms\Components\Select::make('disaster_category_id')
                            ->relationship('disasterCategory', 'name')
                            ->searchable()
                            ->preload()
                            ->label('Kategori Bencana'),

                        Forms\Components\DatePicker::make('date')
                            ->required()
                            ->label('Tanggal Identifikasi'),

                        Forms\Components\TimePicker::make('time')
                            ->label('Waktu Identifikasi'),

                        Forms\Components\TextInput::make('location_name')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->label('Nama Lokasi')
                            ->helperText('Otomatis terisi dari laporan bencana, tetapi dapat diedit'),

                        Forms\Components\TextInput::make('latitude')
                            ->maxLength(50)
                            ->label('Latitude')
                            ->disabled()
                            ->dehydrated()
                            ->helperText('Otomatis terisi dari laporan bencana'),

                        Forms\Components\TextInput::make('longitude')
                            ->maxLength(50)
                            ->label('Longitude')
                            ->disabled()
                            ->dehydrated()
                            ->helperText('Otomatis terisi dari laporan bencana'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Detail Bencana')
                    ->schema([
                        Forms\Components\Textarea::make('cause')
                            ->maxLength(65535)
                            ->label('Penyebab Bencana')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('chronology')
                            ->maxLength(65535)
                            ->label('Kronologi Kejadian')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('actions_taken')
                            ->maxLength(65535)
                            ->label('Tindakan yang Sudah Dilakukan')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('urgent_needs')
                            ->maxLength(65535)
                            ->label('Kebutuhan Mendesak')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Data Korban per Kartu Keluarga (KK) - Opsional')
                    ->description('Tambahkan data korban berdasarkan Kartu Keluarga untuk pendataan yang lebih akurat (tidak wajib diisi)')
                    ->schema([
                        Forms\Components\Repeater::make('disasterVictims')
                            ->relationship('disasterVictims')
                            ->schema([
                                Forms\Components\TextInput::make('nomor_kk')
                                    ->label('Nomor KK')
                                    ->length(16)
                                    ->numeric()
                                    ->helperText('16 digit nomor Kartu Keluarga')
                                    ->placeholder('3201234567890123'),

                                Forms\Components\TextInput::make('jumlah_jiwa')
                                    ->numeric()
                                    ->minValue(1)
                                    ->label('Jumlah Jiwa')
                                    ->helperText('Jumlah jiwa dalam KK yang terdampak'),

                                Forms\Components\TextInput::make('nama_kepala_keluarga')
                                    ->label('Nama Kepala Keluarga')
                                    ->maxLength(255)
                                    ->placeholder('Nama lengkap kepala keluarga'),

                                Forms\Components\Textarea::make('alamat')
                                    ->label('Alamat Lengkap')
                                    ->rows(2)
                                    ->columnSpanFull()
                                    ->placeholder('Alamat lengkap sesuai KK'),

                                Forms\Components\TextInput::make('no_hp')
                                    ->label('No HP/WhatsApp')
                                    ->tel()
                                    ->maxLength(15)
                                    ->placeholder('08123456789'),

                                Forms\Components\Textarea::make('keterangan')
                                    ->label('Keterangan Tambahan')
                                    ->rows(2)
                                    ->columnSpanFull()
                                    ->placeholder('Kondisi, kebutuhan khusus, atau informasi penting lainnya'),
                            ])
                            ->columns(2)
                            ->columnSpanFull()
                            ->collapsible()
                            ->cloneable()
                            ->reorderable()
                            ->deleteAction(
                                fn ($action) => $action->requiresConfirmation()
                            )
                            ->itemLabel(fn (array $state): ?string =>
                                isset($state['nomor_kk'])
                                    ? 'KK: ' . $state['nomor_kk'] . ' (' . ($state['jumlah_jiwa'] ?? 0) . ' jiwa)'
                                    : 'Data KK Baru'
                            )
                            ->addActionLabel('Tambah Data KK')
                            ->defaultItems(0),
                    ])
                    ->collapsible()
                    ->collapsed(false),

                Forms\Components\Section::make('Kerusakan & Kerugian')
                    ->schema([
                        Forms\Components\Repeater::make('damages')
                            ->label('Detail Kerusakan')
                            ->schema([
                                Forms\Components\TextInput::make('item')
                                    ->label('Item Kerusakan')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Rumah, Jembatan, Jalan'),

                                Forms\Components\TextInput::make('quantity')
                                    ->label('Kuantitas/Jumlah')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->required()
                                    ->placeholder('Jumlah item')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, $state, Get $get) {
                                        // Recalculate total when quantity changes
                                        $damages = $get('damages') ?? [];
                                        $total = 0;
                                        if (is_array($damages)) {
                                            foreach ($damages as $damage) {
                                                $quantity = (int) ($damage['quantity'] ?? 1);
                                                $estimatedLoss = (int) str_replace(['.', ','], '', $damage['estimated_loss'] ?? '0');
                                                $total += $quantity * $estimatedLoss;
                                            }
                                        }
                                        $set('losses', $total);
                                    }),

                                Forms\Components\TextInput::make('estimated_loss')
                                    ->label('Estimasi Kerugian Per Unit')
                                    ->prefix('Rp')
                                    ->required()
                                    ->numeric()
                                    ->inputMode('numeric')
                                    ->mask(RawJs::make('$money($input, \'.\', \',\', 0)'))
                                    ->stripCharacters(['.', ','])
                                    ->dehydrateStateUsing(fn ($state) => (int) str_replace(['.', ','], '', $state ?? '0'))
                                    ->placeholder('Contoh: 1000000')
                                    ->helperText('Harga kerugian untuk 1 unit item')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, $state, Get $get) {
                                        // Recalculate total when estimated_loss changes
                                        $damages = $get('damages') ?? [];
                                        $total = 0;
                                        if (is_array($damages)) {
                                            foreach ($damages as $damage) {
                                                $quantity = (int) ($damage['quantity'] ?? 1);
                                                $estimatedLoss = (int) str_replace(['.', ','], '', $damage['estimated_loss'] ?? '0');
                                                $total += $quantity * $estimatedLoss;
                                            }
                                        }
                                        $set('losses', $total);
                                    }),
                            ])
                            ->columns(3)
                            ->columnSpanFull()
                            ->collapsible()
                            ->cloneable()
                            ->reorderable()
                            ->deleteAction(
                                fn ($action) => $action->requiresConfirmation()
                            )
                            ->itemLabel(fn (array $state): ?string =>
                                isset($state['item'])
                                    ? $state['item'] . ' (' . ($state['quantity'] ?? 1) . ' unit) - Rp ' . number_format(
                                        (int) ($state['quantity'] ?? 1) * (int) str_replace(['.', ','], '', $state['estimated_loss'] ?? '0'),
                                        0, ',', '.'
                                    )
                                    : 'Item Kerusakan Baru'
                            )
                            ->addActionLabel('Tambah Baris')
                            ->defaultItems(0)
                            ->helperText('Tambahkan detail kerusakan. Total per item = Kuantitas × Estimasi Kerugian Per Unit')
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state) {
                                // Recalculate total when items are added/removed
                                $total = 0;
                                if (is_array($state)) {
                                    foreach ($state as $damage) {
                                        $quantity = (int) ($damage['quantity'] ?? 1);
                                        $estimatedLoss = (int) str_replace(['.', ','], '', $damage['estimated_loss'] ?? '0');
                                        $total += $quantity * $estimatedLoss;
                                    }
                                }
                                $set('losses', $total);
                            }),

                        Forms\Components\TextInput::make('losses')
                            ->label('Total Estimasi Kerugian')
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated()
                            ->mask(RawJs::make('$money($input, \'.\', \',\', 0)'))
                            ->helperText('Otomatis terhitung dari detail kerusakan di atas')
                            ->formatStateUsing(fn ($state) => $state ? number_format((float) $state, 0, ',', '.') : '0')
                            ->extraInputAttributes(['style' => 'background-color: #f3f4f6; font-weight: bold;']),
                    ]),

                Forms\Components\Section::make('Lampiran')
                    ->schema([
                        Forms\Components\FileUpload::make('attachments')
                            ->multiple()
                            ->image()
                            ->directory('disaster-identifications')
                            ->disk('public')
                            ->maxSize(5120)
                            ->label('Gambar')
                            ->helperText('Upload gambar identifikasi (maks 5MB per file). Pada mode edit, hanya upload gambar baru yang ingin ditambahkan.')
                            ->columnSpanFull()
                            ->afterStateHydrated(function ($component, $state, $operation) {
                                // Ensure state is array for view/edit operations
                                if (is_string($state)) {
                                    $state = json_decode($state, true) ?? [];
                                }

                                // For edit mode, clear existing files to avoid conflicts
                                if ($operation === 'edit') {
                                    $component->state(null);
                                } else {
                                    // For view mode, set the decoded array
                                    $component->state($state);
                                }
                            })
                            ->dehydrated(fn ($state) => filled($state)),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('disasterReport.title')
                    ->searchable()
                    ->limit(30)
                    ->label('Laporan'),

                Tables\Columns\TextColumn::make('disasterCategory.name')
                    ->searchable()
                    ->badge()
                    ->color('warning')
                    ->label('Kategori'),

                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable()
                    ->label('Tanggal')
                    ->description(fn ($record) => $record->time ? $record->time->format('H:i') : null),

                Tables\Columns\TextColumn::make('location_name')
                    ->searchable()
                    ->limit(30)
                    ->label('Lokasi'),

                Tables\Columns\TextColumn::make('losses')
                    ->label('Estimasi Kerugian')
                    ->money('IDR')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dibuat Pada'),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('disaster_category_id')
                    ->relationship('disasterCategory', 'name')
                    ->label('Kategori'),

                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('date', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->label('Lihat'),
                    Tables\Actions\EditAction::make()
                        ->label('Edit'),
                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus'),

                    // Export Actions
                    Tables\Actions\Action::make('export_pdf')
                        ->label('Ekspor PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->url(fn ($record) => route('identifications.export.pdf', ['ids' => $record->id]))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('export_excel')
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->url(fn ($record) => route('identifications.export.excel', ['ids' => $record->id]))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('export_word')
                        ->label('Ekspor Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->url(fn ($record) => route('identifications.export.word', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                ])
                    ->label('Aksi'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus yang Dipilih'),

                    // Bulk Export Actions
                    Tables\Actions\BulkAction::make('export_pdf')
                        ->label('Ekspor ke PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('identifications.export.pdf', ['ids' => $ids]);
                        }),

                    Tables\Actions\BulkAction::make('export_excel')
                        ->label('Ekspor ke Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('identifications.export.excel', ['ids' => $ids]);
                        }),

                    Tables\Actions\BulkAction::make('export_word')
                        ->label('Ekspor ke Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('identifications.export.word', ['ids' => $ids]);
                        }),
                ])
                    ->label('Aksi Massal'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_all_pdf')
                    ->label('Ekspor Semua ke PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(route('identifications.export.pdf'))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export_all_excel')
                    ->label('Ekspor Semua ke Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->url(route('identifications.export.excel'))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export_all_word')
                    ->label('Ekspor Semua ke Word')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->url(route('identifications.export.word'))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListDisasterIdentifications::route('/'),
            'create' => Pages\CreateDisasterIdentification::route('/create'),
            'edit' => Pages\EditDisasterIdentification::route('/{record}/edit'),
            'view' => Pages\ViewDisasterIdentification::route('/{record}'),
        ];
    }
}
