<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ImportantContactResource\Pages;
use App\Filament\Resources\ImportantContactResource\RelationManagers;
use App\Models\ImportantNumber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ImportantContactResource extends Resource
{
    protected static ?string $model = ImportantNumber::class;

    protected static ?string $navigationGroup = 'Profil Instansi';
    protected static ?string $label = 'Kontak Penting';
    protected static ?string $pluralLabel = 'Kontak Penting';
    protected static ?string $navigationIcon = 'heroicon-o-phone';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->label('Telepon')
                    ->tel()
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('icon')
                    ->label('Icon')
                    ->image()
                    ->directory('images/contacts')
                    ->disk('public')
                    ->visibility('public')
                    ->maxSize(6144)
                    ->helperText('Ukuran file maksimal: 6MB. Kosongkan jika tidak ingin mengubah icon.')
                    ->afterStateHydrated(function ($component, $state, $operation) {
                        if ($operation === 'edit') {
                            $component->state(null);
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
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable(),
                Tables\Columns\TextColumn::make('icon')
                    ->label('Preview Gambar')
                    ->formatStateUsing(fn ($state) => $state ? '<img src="' . asset('storage/' . $state) . '" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">' : 'Tidak Ada Gambar')
                    ->html(),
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
            'index' => Pages\ListImportantContacts::route('/'),
            'create' => Pages\CreateImportantContact::route('/create'),
            'view' => Pages\ViewImportantContact::route('/{record}'),
            'edit' => Pages\EditImportantContact::route('/{record}/edit'),
        ];
    }
}
