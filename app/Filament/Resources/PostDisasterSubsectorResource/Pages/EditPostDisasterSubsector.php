<?php

namespace App\Filament\Resources\PostDisasterSubsectorResource\Pages;

use App\Filament\Resources\PostDisasterSubsectorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPostDisasterSubsector extends EditRecord
{
    protected static string $resource = PostDisasterSubsectorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
