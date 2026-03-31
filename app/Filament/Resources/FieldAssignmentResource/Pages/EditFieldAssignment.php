<?php

namespace App\Filament\Resources\FieldAssignmentResource\Pages;

use App\Filament\Resources\FieldAssignmentResource;
use App\Http\Controllers\PushNotificationController;
use App\Models\DisasterReport;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditFieldAssignment extends EditRecord
{
    protected static string $resource = FieldAssignmentResource::class;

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

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Convert team_member array to JSON
        if (isset($data['team_member'])) {
            $data['team_member'] = json_encode(array_map('intval', $data['team_member']));
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Update disaster report
        $disasterReport = DisasterReport::findOrFail($this->record->report_id);
        $disasterReport->status = $this->record->status == 'finish' ? 'finish' : 'process';
        $disasterReport->admin_id = Auth::id();
        $disasterReport->tim_id = $this->record->team_leader;
        $disasterReport->save();

        // Send notification to team
        // Check if team_member is already an array or needs to be decoded
        $teamMembers = is_array($this->record->team_member)
            ? $this->record->team_member
            : json_decode($this->record->team_member, true);

        $title = "Update dari admin";
        $message = $this->record->feedback_report ?? "Status tugas diupdate";

        $pushController = app(PushNotificationController::class);
        $pushController->sendNotificationToTeam($this->record->team_leader, $teamMembers, $title, $message);
    }
}
