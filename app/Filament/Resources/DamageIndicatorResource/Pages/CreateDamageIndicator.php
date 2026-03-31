<?php

namespace App\Filament\Resources\DamageIndicatorResource\Pages;

use App\Filament\Resources\DamageIndicatorResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateDamageIndicator extends CreateRecord
{
    protected static string $resource = DamageIndicatorResource::class;

    /**
     * Mutate form data before creating record
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    /**
     * Get the page title
     */
    public function getTitle(): string
    {
        return 'Tambah Indikator Kerusakan';
    }

    /**
     * Get the page heading
     */
    public function getHeading(): string
    {
        return 'Tambah Indikator Kerusakan';
    }

    /**
     * Get the page subheading
     */
    public function getSubheading(): ?string
    {
        return 'Buat template indikator kerusakan baru untuk checklist tim lapangan';
    }

    /**
     * Get redirect URL after create
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Get notification message after create
     */
    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Indikator kerusakan berhasil ditambahkan';
    }
}
