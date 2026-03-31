<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SakuBookResource\Pages;
use App\Filament\Resources\SakuBookResource\RelationManagers;
use App\Models\SakuBook;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SakuBookResource extends Resource
{
    protected static ?string $model = SakuBook::class;

    protected static ?string $navigationGroup = 'Buku Pedoman';
    protected static ?string $label = 'Buku Saku';
    protected static ?string $pluralLabel = 'Buku Saku';
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('file')
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->disk('public')
                    ->directory('files/saku-book')
                    ->preserveFilenames()
                    ->maxSize(15240)
                    ->acceptedFileTypes(['application/pdf'])
                    ->helperText('Max file size: 15MB. Kosongkan jika tidak ingin mengubah file.')
                    ->label('File (PDF)')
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
                    ->searchable(),
                Tables\Columns\TextColumn::make('file')
                    ->url(fn (SakuBook $record): string => asset('storage/' . $record->file))
                    ->openUrlInNewTab()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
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
            'index' => Pages\ListSakuBooks::route('/'),
            'create' => Pages\CreateSakuBook::route('/create'),
            'view' => Pages\ViewSakuBook::route('/{record}'),
            'edit' => Pages\EditSakuBook::route('/{record}/edit'),
        ];
    }
}
