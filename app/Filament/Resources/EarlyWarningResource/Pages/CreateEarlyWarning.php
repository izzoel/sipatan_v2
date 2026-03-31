<?php

namespace App\Filament\Resources\EarlyWarningResource\Pages;

use App\Filament\Resources\EarlyWarningResource;
use App\Http\Controllers\PushNotificationController;
use App\Models\Subdistrict;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateEarlyWarning extends CreateRecord
{
    protected static string $resource = EarlyWarningResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        // Get subdistrict IDs from the created record
        $subdistrictIds = $this->record->subdistricts()->pluck('subdistricts.id')->toArray();

        if (!empty($subdistrictIds)) {
            // Get subdistrict names for the notification message
            $affectedLocations = Subdistrict::whereIn('id', $subdistrictIds)->pluck('name')->toArray();

            $title = "Peringatan Dini: " . $this->record->title;
            $message = "Peringatan dini bencana di wilayah: " . implode(', ', $affectedLocations) . ". Harap tetap waspada.";

            $pushNotificationController = app(PushNotificationController::class);
            $pushNotificationController->sendNotificationToSubdistrictUsers($subdistrictIds, $title, $message);
        }
    }
}
