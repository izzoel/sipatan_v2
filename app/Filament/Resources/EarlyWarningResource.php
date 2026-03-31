<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EarlyWarningResource\Pages;
use App\Filament\Resources\EarlyWarningResource\RelationManagers;
use App\Models\EarlyWarning;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EarlyWarningResource extends Resource
{
    protected static ?string $model = EarlyWarning::class;

    protected static ?string $navigationGroup = 'Peringatan';
    protected static ?string $label = 'Peringatan Dini';
    protected static ?string $pluralLabel = 'Peringatan Dini';
    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->directory('images/early-warnings')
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
                Forms\Components\Select::make('disaster_category_id')
                        ->label('Kategori Bencana')
                        ->relationship('disasterCategory', 'name')
                        ->preload()
                        ->searchable()
                        ->required(),
                //select multiple subdistrict
                Forms\Components\Select::make('subdistrict_id')
                    ->label('Kecamatan')
                    ->multiple()
                    ->relationship('subdistricts', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),
                Forms\Components\DatePicker::make('disaster_forecast_date')
                    ->label('Tanggal Prakiraan Bencana')
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                Tables\Columns\TextColumn::make('image')
                    ->label('Preview Gambar')
                    ->formatStateUsing(fn ($state) => $state ? '<img src="' . asset('storage/' . $state) . '" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">' : 'Tidak Ada Gambar')
                    ->html(),
                //show disaster_category name
                Tables\Columns\TextColumn::make('disasterCategory.name')
                    ->label('Kategori Bencana')
                    ->sortable(),
                //show affected location from subdistricts relationship
                Tables\Columns\TextColumn::make('subdistricts.name')
                    ->label('Kecamatan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('disaster_forecast_date')
                    ->label('Tanggal Prakiraan')
                    ->date()
                    ->sortable(),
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
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListEarlyWarnings::route('/'),
            'create' => Pages\CreateEarlyWarning::route('/create'),
            'view' => Pages\ViewEarlyWarning::route('/{record}'),
            'edit' => Pages\EditEarlyWarning::route('/{record}/edit'),
        ];
    }
}
