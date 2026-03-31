<?php

namespace App\Filament\Resources\PostDisasterInfrastructureResource\Pages;

use App\Filament\Resources\PostDisasterInfrastructureResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPostDisasterInfrastructures extends ListRecords
{
    protected static string $resource = PostDisasterInfrastructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
