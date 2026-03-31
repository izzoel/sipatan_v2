<?php

namespace App\Filament\Resources\LogisticTransactionResource\Pages;

use App\Filament\Resources\LogisticTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLogisticTransactions extends ListRecords
{
    protected static string $resource = LogisticTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
