<?php

namespace App\Filament\Resources\PostDisasterReportResource\Pages;

use App\Filament\Resources\PostDisasterReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPostDisasterReports extends ListRecords
{
    protected static string $resource = PostDisasterReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
