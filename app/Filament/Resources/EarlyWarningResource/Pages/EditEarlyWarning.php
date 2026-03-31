<?php

namespace App\Filament\Resources\EarlyWarningResource\Pages;

use App\Filament\Resources\EarlyWarningResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEarlyWarning extends EditRecord
{
    protected static string $resource = EarlyWarningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure JSON fields are properly decoded as arrays
        if (isset($data['subdistrict_id']) && is_string($data['subdistrict_id'])) {
            $data['subdistrict_id'] = json_decode($data['subdistrict_id'], true) ?? [];
        }
        if (isset($data['affected_locations']) && is_string($data['affected_locations'])) {
            $data['affected_locations'] = json_decode($data['affected_locations'], true) ?? [];
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
