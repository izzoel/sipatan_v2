<?php

namespace App\Filament\Resources\PostDisasterReportResource\Pages;

use App\Filament\Resources\PostDisasterReportResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePostDisasterReport extends CreateRecord
{
    protected static string $resource = PostDisasterReportResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
