<?php

namespace App\Filament\Resources\DisasterCategoryResource\Pages;

use App\Filament\Resources\DisasterCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDisasterCategory extends CreateRecord
{
    protected static string $resource = DisasterCategoryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
