<?php

namespace App\Filament\Resources\PostDisasterInfrastructureResource\Pages;

use App\Filament\Resources\PostDisasterInfrastructureResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPostDisasterInfrastructure extends ViewRecord
{
    protected static string $resource = PostDisasterInfrastructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
