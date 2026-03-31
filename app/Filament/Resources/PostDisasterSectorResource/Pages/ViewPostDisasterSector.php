<?php

namespace App\Filament\Resources\PostDisasterSectorResource\Pages;

use App\Filament\Resources\PostDisasterSectorResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPostDisasterSector extends ViewRecord
{
    protected static string $resource = PostDisasterSectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
