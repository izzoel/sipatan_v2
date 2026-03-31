<?php

namespace App\Filament\Resources\DisasterIdentificationResource\Pages;

use App\Filament\Resources\DisasterIdentificationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDisasterIdentification extends CreateRecord
{
    protected static string $resource = DisasterIdentificationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
