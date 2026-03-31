<?php

namespace App\Filament\Resources\DamageIndicatorResource\Pages;

use App\Filament\Resources\DamageIndicatorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListDamageIndicators extends ListRecords
{
    protected static string $resource = DamageIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Indikator')
                ->icon('heroicon-o-plus')
                ->mutateFormDataUsing(function (array $data): array {
                    $data['created_by'] = Auth::id();
                    $data['updated_by'] = Auth::id();
                    return $data;
                }),
        ];
    }

    /**
     * Get the page title
     */
    public function getTitle(): string
    {
        return 'Indikator Kerusakan';
    }

    /**
     * Get the page heading
     */
    public function getHeading(): string
    {
        return 'Indikator Kerusakan';
    }

    /**
     * Get the page subheading
     */
    public function getSubheading(): ?string
    {
        return 'Kelola template indikator kerusakan untuk checklist tim lapangan';
    }
}
