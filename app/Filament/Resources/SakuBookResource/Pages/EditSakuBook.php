<?php

namespace App\Filament\Resources\SakuBookResource\Pages;

use App\Filament\Resources\SakuBookResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSakuBook extends EditRecord
{
    protected static string $resource = SakuBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
