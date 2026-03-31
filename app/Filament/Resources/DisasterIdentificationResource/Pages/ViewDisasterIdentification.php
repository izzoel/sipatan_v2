<?php

namespace App\Filament\Resources\DisasterIdentificationResource\Pages;

use App\Filament\Resources\DisasterIdentificationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDisasterIdentification extends ViewRecord
{
    protected static string $resource = DisasterIdentificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure JSON fields are properly decoded as arrays
        if (isset($data['damages']) && is_string($data['damages'])) {
            $data['damages'] = json_decode($data['damages'], true) ?? [];
        }
        if (isset($data['attachments']) && is_string($data['attachments'])) {
            $data['attachments'] = json_decode($data['attachments'], true) ?? [];
        }

        return $data;
    }
}
