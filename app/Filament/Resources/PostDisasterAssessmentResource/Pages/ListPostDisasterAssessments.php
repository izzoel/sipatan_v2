<?php

namespace App\Filament\Resources\PostDisasterAssessmentResource\Pages;

use App\Filament\Resources\PostDisasterAssessmentResource;
use App\Models\PostDisasterReport;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListPostDisasterAssessments extends ListRecords
{
    protected static string $resource = PostDisasterAssessmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
