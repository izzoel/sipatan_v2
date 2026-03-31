<?php

namespace App\Filament\Resources\PostDisasterInfrastructureResource\Pages;

use App\Filament\Resources\PostDisasterInfrastructureResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPostDisasterInfrastructure extends EditRecord
{
    protected static string $resource = PostDisasterInfrastructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
