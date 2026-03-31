<?php

namespace App\Filament\Resources\SakuBookResource\Pages;

use App\Filament\Resources\SakuBookResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSakuBooks extends ListRecords
{
    protected static string $resource = SakuBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
