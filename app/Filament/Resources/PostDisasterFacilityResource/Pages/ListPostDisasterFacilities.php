<?php

namespace App\Filament\Resources\PostDisasterFacilityResource\Pages;

use App\Filament\Resources\PostDisasterFacilityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPostDisasterFacilities extends ListRecords
{
    protected static string $resource = PostDisasterFacilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
