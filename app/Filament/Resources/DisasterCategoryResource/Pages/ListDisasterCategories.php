<?php

namespace App\Filament\Resources\DisasterCategoryResource\Pages;

use App\Filament\Resources\DisasterCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDisasterCategories extends ListRecords
{
    protected static string $resource = DisasterCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
