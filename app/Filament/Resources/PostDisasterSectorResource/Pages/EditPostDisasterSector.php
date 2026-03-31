<?php

namespace App\Filament\Resources\PostDisasterSectorResource\Pages;

use App\Filament\Resources\PostDisasterSectorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPostDisasterSector extends EditRecord
{
    protected static string $resource = PostDisasterSectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
