<?php

namespace App\Filament\Resources\LogisticsItemResource\Pages;

use App\Filament\Resources\LogisticsItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLogisticsItems extends ListRecords
{
    protected static string $resource = LogisticsItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
