<?php

namespace App\Filament\Resources\FieldAssignmentResource\Pages;

use App\Filament\Resources\FieldAssignmentResource;
use App\Http\Controllers\PushNotificationController;
use App\Models\DisasterReport;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateFieldAssignment extends CreateRecord
{
    protected static string $resource = FieldAssignmentResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Convert team_member array to JSON
        if (isset($data['team_member'])) {
            $data['team_member'] = json_encode(array_map('intval', $data['team_member']));
        }

        // Set default status
        $data['status'] = $data['status'] ?? 'process';

        return $data;
    }

    protected function afterCreate(): void
    {
        // Update disaster report
        $disasterReport = DisasterReport::findOrFail($this->record->report_id);
        $disasterReport->status = 'otw';
        $disasterReport->admin_id = Auth::id();
        $disasterReport->tim_id = $this->record->team_leader;
        $disasterReport->save();

        // Send notification to team
        // Check if team_member is already an array or needs to be decoded
        $teamMembers = is_array($this->record->team_member)
            ? $this->record->team_member
            : json_decode($this->record->team_member, true);

        $title = "Ada penugasan bencana untuk anda.";
        $message = "Penanganan bencana dengan tim {$this->record->name}";

        $pushController = app(PushNotificationController::class);
        $pushController->sendNotificationToTeam($this->record->team_leader, $teamMembers, $title, $message);

        // Send notification to reporter (user who created the disaster report)
        if ($disasterReport->user_id) {
            $reporterTitle = "Tim telah ditugaskan untuk laporan Anda";
            $reporterMessage = "Tim {$this->record->name} telah ditugaskan untuk menangani laporan bencana Anda: {$disasterReport->title}";
            $pushController->sendNotificationToReporter($disasterReport->user_id, $reporterTitle, $reporterMessage);
        }
    }
}
