<?php

namespace App\Filament\Resources\DisasterNewsResource\Pages;

use App\Filament\Resources\DisasterNewsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDisasterNews extends ListRecords
{
    protected static string $resource = DisasterNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
