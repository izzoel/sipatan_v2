<?php

namespace App\Filament\Resources\LogisticsItemResource\Pages;

use App\Filament\Resources\LogisticsItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLogisticsItem extends CreateRecord
{
    protected static string $resource = LogisticsItemResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set current_stock = initial_stock when creating
        $data['current_stock'] = $data['initial_stock'];
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
