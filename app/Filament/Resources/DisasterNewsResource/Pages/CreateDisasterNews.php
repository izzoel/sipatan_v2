<?php

namespace App\Filament\Resources\DisasterNewsResource\Pages;

use App\Filament\Resources\DisasterNewsResource;
use App\Http\Controllers\PushNotificationController;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDisasterNews extends CreateRecord
{
    protected static string $resource = DisasterNewsResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        $notificationController = app(PushNotificationController::class);
        $notificationController->sendNotificationToUsers(
            $this->record->title,
            $this->record->sub_description
        );
    }
}
