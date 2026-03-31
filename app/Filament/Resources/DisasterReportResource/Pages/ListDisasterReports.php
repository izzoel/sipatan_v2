<?php

namespace App\Filament\Resources\DisasterReportResource\Pages;

use App\Filament\Resources\DisasterReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDisasterReports extends ListRecords
{
    protected static string $resource = DisasterReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
