<?php

namespace App\Filament\Resources\PostDisasterReportResource\Pages;

use App\Filament\Resources\PostDisasterReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPostDisasterReport extends ViewRecord
{
    protected static string $resource = PostDisasterReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Ensure JSON fields are properly decoded as arrays
        if (isset($data['images']) && is_string($data['images'])) {
            $data['images'] = json_decode($data['images'], true) ?? [];
        }

        return $data;
    }
}
