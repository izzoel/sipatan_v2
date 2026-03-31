<?php

namespace App\Filament\Resources\LogisticsItemResource\Pages;

use App\Filament\Resources\LogisticsItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLogisticsItem extends ViewRecord
{
    protected static string $resource = LogisticsItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
