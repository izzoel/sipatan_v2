<?php

namespace App\Filament\Resources\PostDisasterAssessmentResource\Pages;

use App\Filament\Resources\PostDisasterAssessmentResource;
use App\Models\PostDisasterAssessment;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditPostDisasterAssessment extends EditRecord
{
    protected static string $resource = PostDisasterAssessmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Hapus Semua Penilaian')
                ->action(function () {
                    DB::beginTransaction();
                    try {
                        $this->record->assessments()->delete();
                        $this->record->recalculateLosses();
                        DB::commit();
                        $this->redirect($this->getResource()::getUrl('index'));
                    } catch (\Exception $e) {
                        DB::rollBack();
                        throw $e;
                    }
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // The data now comes from PostDisasterReport
        // Assessments are loaded via relationship
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Handle assessments relationship saving
        if (isset($data['assessments'])) {
            foreach ($data['assessments'] as &$assessmentData) {
                if (isset($assessmentData['sub_indicator_ids']) && is_array($assessmentData['sub_indicator_ids'])) {
                    $assessmentData['sub_indicator_ids'] = array_map('intval', $assessmentData['sub_indicator_ids']);
                }
                $assessmentData['updated_by'] = auth()->id();
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Recalculate totals after updating assessments
        $this->record->recalculateLosses();
    }
}
