<?php

namespace App\Filament\Resources\ImportantContactResource\Pages;

use App\Filament\Resources\ImportantContactResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateImportantContact extends CreateRecord
{
    protected static string $resource = ImportantContactResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
