<?php

namespace App\Filament\Resources\PostDisasterFacilityResource\Pages;

use App\Filament\Resources\PostDisasterFacilityResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPostDisasterFacility extends ViewRecord
{
    protected static string $resource = PostDisasterFacilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
