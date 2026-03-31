<?php

namespace App\Filament\Resources\DisasterNewsResource\Pages;

use App\Filament\Resources\DisasterNewsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDisasterNews extends EditRecord
{
    protected static string $resource = DisasterNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
