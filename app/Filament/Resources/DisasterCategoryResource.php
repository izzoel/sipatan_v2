<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisasterCategoryResource\Pages;
use App\Filament\Resources\DisasterCategoryResource\RelationManagers;
use App\Models\DisasterCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DisasterCategoryResource extends Resource
{
    protected static ?string $model = DisasterCategory::class;

    protected static ?string $navigationGroup = 'Master Data Bencana';
    protected static ?string $label = 'Kategori Bencana';
    protected static ?string $pluralLabel = 'Kategori Bencana';
    protected static ?string $navigationIcon = 'heroicon-o-fire';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->directory('images/disaster-categories')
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
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable(),
                Tables\Columns\TextColumn::make('image')
                    ->label('Preview Gambar')
                    ->formatStateUsing(fn ($state) => $state ? '<img src="' . asset('storage/' . $state) . '" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">' : 'Tidak Ada Gambar')
                    ->html(),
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
            'index' => Pages\ListDisasterCategories::route('/'),
            'create' => Pages\CreateDisasterCategory::route('/create'),
            'view' => Pages\ViewDisasterCategory::route('/{record}'),
            'edit' => Pages\EditDisasterCategory::route('/{record}/edit'),
        ];
    }
}
