<?php

namespace App\Filament\Resources\LogisticsItemResource\Pages;

use App\Filament\Resources\LogisticsItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLogisticsItem extends EditRecord
{
    protected static string $resource = LogisticsItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
