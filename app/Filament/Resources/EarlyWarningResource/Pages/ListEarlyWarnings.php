<?php

namespace App\Filament\Resources\EarlyWarningResource\Pages;

use App\Filament\Resources\EarlyWarningResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEarlyWarnings extends ListRecords
{
    protected static string $resource = EarlyWarningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
