<?php

namespace App\Filament\Resources\FieldAssignmentResource\Pages;

use App\Filament\Resources\FieldAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFieldAssignments extends ListRecords
{
    protected static string $resource = FieldAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
