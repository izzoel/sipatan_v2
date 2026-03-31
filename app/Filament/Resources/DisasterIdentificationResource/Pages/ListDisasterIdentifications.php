<?php

namespace App\Filament\Resources\DisasterIdentificationResource\Pages;

use App\Filament\Resources\DisasterIdentificationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDisasterIdentifications extends ListRecords
{
    protected static string $resource = DisasterIdentificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
