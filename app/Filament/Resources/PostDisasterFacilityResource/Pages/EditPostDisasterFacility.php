<?php

namespace App\Filament\Resources\PostDisasterFacilityResource\Pages;

use App\Filament\Resources\PostDisasterFacilityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPostDisasterFacility extends EditRecord
{
    protected static string $resource = PostDisasterFacilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
