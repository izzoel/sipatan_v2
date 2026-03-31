<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FieldAssignmentResource\Pages;
use App\Filament\Resources\FieldAssignmentResource\RelationManagers;
use App\Models\FieldAssignment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FieldAssignmentResource extends Resource
{
    protected static ?string $model = FieldAssignment::class;

    protected static ?string $navigationGroup = 'Penugasan';
    protected static ?string $label = 'Penugasan Lapangan';
    protected static ?string $pluralLabel = 'Penugasan Lapangan';
    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //select report_id from relationship disasterReport title (only accepted status)
                Forms\Components\Select::make('report_id')
                    ->label('Laporan Bencana')
                    ->required()
                    ->preload()
                    ->searchable()
                    ->relationship(
                        name: 'disasterReport',
                        titleAttribute: 'title',
                        modifyQueryUsing: fn (Builder $query) => $query->where('status', 'accepted')
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->title . ' - ' . $record->location_name),
                    //select team_leader from relationship user name (only leader status)
                Forms\Components\Select::make('team_leader')
                    ->label('Ketua Tim')
                    ->required()
                    ->preload()
                    ->searchable()
                    ->relationship(
                        name: 'teamLeader',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->where('status', 'leader')
                    ),
                Forms\Components\TextInput::make('name')
                    ->label('Nama Tim')
                    ->required()
                    ->maxLength(255),
                    //select multiple team member (only member status)
                Forms\Components\Select::make('team_member')
                    ->label('Anggota Tim')
                    ->multiple()
                    ->options(
                        \App\Models\User::where('status', 'member')->pluck('name', 'id')->toArray()
                    )
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('equipment_description')
                    ->label('Deskripsi Peralatan')
                    ->maxLength(255),
                Forms\Components\Textarea::make('feedback_report')
                    ->label('Laporan Feedback')
                    ->columnSpanFull(),
                    //select status with options: in Process, finish
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->required()
                    ->options([
                        'process' => 'Dalam Proses',
                        'finish' => 'Selesai',
                    ])
                    ->default('process'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //report name from report relationship

                Tables\Columns\TextColumn::make('disasterReport.title')
                    ->label('Judul Laporan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('teamLeader.name')
                    ->label('Ketua Tim')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Tim')
                    ->searchable(),
                Tables\Columns\TextColumn::make('equipment_description')
                    ->label('Deskripsi Peralatan')
                    ->searchable(),
                    //status with options: sent, otw, process, accepted, finish with color badge
                    Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'process' => 'yellow',
                        'finish' => 'primary',
                        default => 'secondary',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'process' => 'Dalam Proses',
                        'finish' => 'Selesai',
                        default => ucfirst($state),
                    })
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
            'index' => Pages\ListFieldAssignments::route('/'),
            'create' => Pages\CreateFieldAssignment::route('/create'),
            'edit' => Pages\EditFieldAssignment::route('/{record}/edit'),
        ];
    }
}
