<?php

namespace App\Filament\Resources\DisasterCategoryResource\Pages;

use App\Filament\Resources\DisasterCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDisasterCategory extends EditRecord
{
    protected static string $resource = DisasterCategoryResource::class;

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
