<?php

namespace App\Filament\Resources\DisasterReportResource\Pages;

use App\Filament\Resources\DisasterReportResource;
use App\Http\Controllers\PushNotificationController;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDisasterReport extends EditRecord
{
    protected static string $resource = DisasterReportResource::class;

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

    protected function afterSave(): void
    {
        // Check if status was changed
        if ($this->record->wasChanged('status') && $this->record->user_id) {
            $notificationController = app(PushNotificationController::class);
            $notificationController->sendNotificationToUser(
                $this->record->user_id,
                'Status laporan anda',
                "Laporan anda '{$this->record->title}' sedang dalam {$this->record->status}."
            );
        }
    }
}
