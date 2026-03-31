<?php

namespace App\Filament\Resources\DisasterReportResource\Pages;

use App\Filament\Resources\DisasterReportResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDisasterReport extends CreateRecord
{
    protected static string $resource = DisasterReportResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
