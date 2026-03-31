<?php

namespace App\Filament\Resources\PostDisasterSectorResource\Pages;

use App\Filament\Resources\PostDisasterSectorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPostDisasterSectors extends ListRecords
{
    protected static string $resource = PostDisasterSectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
