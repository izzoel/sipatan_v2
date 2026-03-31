<?php

namespace App\Filament\Resources\PostDisasterReportResource\Pages;

use App\Filament\Resources\PostDisasterReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPostDisasterReport extends EditRecord
{
    protected static string $resource = PostDisasterReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure JSON fields are properly decoded as arrays
        if (isset($data['images']) && is_string($data['images'])) {
            $data['images'] = json_decode($data['images'], true) ?? [];
        }

        // Ensure numeric currency fields are properly formatted
        // Convert decimal to integer for display
        if (isset($data['estimated_damage'])) {
            $data['estimated_damage'] = (int) $data['estimated_damage'];
        }
        if (isset($data['estimated_loss'])) {
            $data['estimated_loss'] = (int) $data['estimated_loss'];
        }
        if (isset($data['total_estimated'])) {
            $data['total_estimated'] = (int) $data['total_estimated'];
        }
        if (isset($data['unit_price'])) {
            $data['unit_price'] = (int) $data['unit_price'];
        }
        if (isset($data['estimated_content_value'])) {
            $data['estimated_content_value'] = (int) $data['estimated_content_value'];
        }

        return $data;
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
