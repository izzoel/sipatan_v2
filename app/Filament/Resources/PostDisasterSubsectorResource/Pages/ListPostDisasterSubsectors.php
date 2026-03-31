<?php

namespace App\Filament\Resources\PostDisasterSubsectorResource\Pages;

use App\Filament\Resources\PostDisasterSubsectorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPostDisasterSubsectors extends ListRecords
{
    protected static string $resource = PostDisasterSubsectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
