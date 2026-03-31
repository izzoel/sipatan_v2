<?php

namespace App\Filament\Resources\SakuBookResource\Pages;

use App\Filament\Resources\SakuBookResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSakuBook extends CreateRecord
{
    protected static string $resource = SakuBookResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
