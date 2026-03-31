<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisasterNewsResource\Pages;
use App\Filament\Resources\DisasterNewsResource\RelationManagers;
use App\Models\DisasterNews;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DisasterNewsResource extends Resource
{
    protected static ?string $model = DisasterNews::class;

    protected static ?string $navigationGroup = 'Master Data Bencana';
    protected static ?string $label = 'Berita Bencana';
    protected static ?string $pluralLabel = 'Berita Bencana';
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('disaster_date')
                    ->label('Tanggal Bencana')
                    ->required(),
                Forms\Components\TextInput::make('disaster_location')
                    ->label('Lokasi Bencana')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('sub_description')
                    ->label('Sub Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('news_source')
                    ->label('Sumber Berita')
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image')
                    ->label('Gambar')
                    ->image()
                    ->directory('images/disaster-news')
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
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                Tables\Columns\TextColumn::make('disaster_date')
                    ->label('Tanggal Bencana')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('disaster_location')
                    ->label('Lokasi Bencana')
                    ->searchable(),
                Tables\Columns\TextColumn::make('news_source')
                    ->label('Sumber Berita')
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
                // Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('image')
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
            'index' => Pages\ListDisasterNews::route('/'),
            'create' => Pages\CreateDisasterNews::route('/create'),
            'view' => Pages\ViewDisasterNews::route('/{record}'),
            'edit' => Pages\EditDisasterNews::route('/{record}/edit'),
        ];
    }
}
