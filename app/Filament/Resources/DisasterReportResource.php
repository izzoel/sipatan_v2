<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisasterReportResource\Pages;
use App\Filament\Resources\DisasterReportResource\RelationManagers;
use App\Models\DisasterReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DisasterReportResource extends Resource
{
    protected static ?string $model = DisasterReport::class;

    protected static ?string $navigationGroup = 'Master Data Bencana';
    protected static ?string $label = 'Laporan Bencana';
    protected static ?string $pluralLabel = 'Laporan Bencana';
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //select user
                Forms\Components\Select::make('user_id')
                    ->label('Nama Pelapor (Opsional)')
                    ->relationship('user', 'name')
                    ->preload()
                    ->searchable(),
                Forms\Components\TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('disaster_category_id')
                        ->label('Kategori Bencana')
                        ->relationship('category', 'name')
                        ->preload(),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('latlong')
                    ->label('Latitude, Longitude')
                    ->required()
                    ->maxLength(255)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (!$state) return;

                        // Parse latlong string (format: "lat,long" or "lat, long")
                        $coords = array_map('trim', explode(',', $state));
                        if (count($coords) !== 2) return;

                        $disasterLat = floatval($coords[0]);
                        $disasterLng = floatval($coords[1]);

                        // Get company profile coordinates
                        $company = \App\Models\CompanyProfile::first();
                        if (!$company || !$company->latitude || !$company->longitude) return;

                        $companyLat = floatval($company->latitude);
                        $companyLng = floatval($company->longitude);

                        // Calculate distance using Haversine formula
                        $earthRadius = 6371; // km
                        $latDiff = deg2rad($disasterLat - $companyLat);
                        $lngDiff = deg2rad($disasterLng - $companyLng);

                        $a = sin($latDiff / 2) * sin($latDiff / 2) +
                             cos(deg2rad($companyLat)) * cos(deg2rad($disasterLat)) *
                             sin($lngDiff / 2) * sin($lngDiff / 2);
                        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
                        $distance = $earthRadius * $c;

                        $set('distance', round($distance, 2));
                    })
                    ->helperText('Format: latitude, longitude (contoh: -6.9175, 107.6191)'),
                Forms\Components\TextInput::make('distance')
                    ->label('Jarak (KM)')
                    ->numeric()
                    ->required()
                    ->maxLength(255)
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Otomatis terhitung dari koordinat lokasi bencana dan kantor BPBD'),
                Forms\Components\TextInput::make('location_name')
                    ->label('Nama Lokasi')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->directory('images/disaster-reports')
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(6144)
                    ->helperText('Ukuran file maksimal: 6MB. Kosongkan jika tidak ingin mengubah gambar.')
                    ->afterStateHydrated(function ($component, $state, $operation) {
                        // For edit mode, clear existing files to avoid conflicts
                        if ($operation === 'edit') {
                            $component->state(null);
                        }
                        // For view mode, ensure state is properly set
                        elseif ($operation === 'view') {
                            $component->state($state);
                        }
                    })
                    ->dehydrated(fn ($state) => filled($state)),
                Forms\Components\TextInput::make('source')
                    ->label('Sumber Laporan')
                    ->placeholder('Contoh: aplikasi, whatsapp, telegram, telepon, dll')
                    ->helperText('Sumber dari mana laporan ini berasal')
                    ->maxLength(255),
                    //select status with options: sent, otw, process, accepted, finish
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->required()
                    ->options([
                        'sent' => 'Terkirim',
                        'otw' => 'Dalam Perjalanan',
                        'process' => 'Dalam Proses',
                        'accepted' => 'Diterima',
                        'finish' => 'Selesai',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Pengguna')
                    ->sortable(),
                Tables\Columns\TextColumn::make('admin.name')
                    ->label('Nama Admin')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tim.name')
                    ->label('Nama Tim')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                Tables\Columns\TextColumn::make('latlong')
                    ->label('Latitude, Longitude')
                    ->searchable(),
                Tables\Columns\TextColumn::make('distance')
                    ->label('Jarak (KM)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location_name')
                    ->label('Nama Lokasi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('image')
                    ->label('Preview Gambar')
                    ->formatStateUsing(fn ($state) => $state ? '<img src="' . asset('storage/' . $state) . '" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">' : 'Tidak Ada Gambar')
                    ->html(),
                Tables\Columns\TextColumn::make('source')
                    ->label('Sumber Laporan')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'aplikasi' => 'success',
                        'whatsapp' => 'info',
                        'telegram' => 'primary',
                        'telepon' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : 'Tidak Ada'),
                    Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'sent' => 'gray',
                        'otw' => 'blue',
                        'process' => 'yellow',
                        'accepted' => 'green',
                        'finish' => 'primary',
                        default => 'secondary',
                    })
                    //capitalize first letter,
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diupdate Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\Action::make('export_pdf')
                        ->label('Ekspor PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->url(fn ($record) => route('disaster-reports.export.pdf', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('export_excel')
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->url(fn ($record) => route('disaster-reports.export.excel', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                    Tables\Actions\Action::make('export_word')
                        ->label('Ekspor Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->url(fn ($record) => route('disaster-reports.export.word', ['ids' => $record->id]))
                        ->openUrlInNewTab(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('export_pdf')
                        ->label('Ekspor PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->color('danger')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('disaster-reports.export.pdf', ['ids' => $ids]);
                        }),
                    Tables\Actions\BulkAction::make('export_excel')
                        ->label('Ekspor Excel')
                        ->icon('heroicon-o-table-cells')
                        ->color('success')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('disaster-reports.export.excel', ['ids' => $ids]);
                        }),
                    Tables\Actions\BulkAction::make('export_word')
                        ->label('Ekspor Word')
                        ->icon('heroicon-o-document-text')
                        ->color('info')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->implode(',');
                            return redirect()->route('disaster-reports.export.word', ['ids' => $ids]);
                        }),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_all_pdf')
                    ->label('Ekspor Semua ke PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(route('disaster-reports.export.pdf'))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('export_all_excel')
                    ->label('Ekspor Semua ke Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->url(route('disaster-reports.export.excel'))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('export_all_word')
                    ->label('Ekspor Semua ke Word')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->url(route('disaster-reports.export.word'))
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
            'index' => Pages\ListDisasterReports::route('/'),
            'create' => Pages\CreateDisasterReport::route('/create'),
            'view' => Pages\ViewDisasterReport::route('/{record}'),
            'edit' => Pages\EditDisasterReport::route('/{record}/edit'),
        ];
    }
}
