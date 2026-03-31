<?php

namespace App\Filament\Resources\DamageIndicatorResource\Pages;

use App\Filament\Resources\DamageIndicatorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditDamageIndicator extends EditRecord
{
    protected static string $resource = DamageIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Hapus')
                ->requiresConfirmation()
                ->modalHeading('Hapus Indikator Kerusakan')
                ->modalDescription('Apakah Anda yakin ingin menghapus indikator ini? Data tidak dapat dikembalikan.')
                ->modalSubmitActionLabel('Ya, Hapus')
                ->successNotificationTitle('Indikator kerusakan berhasil dihapus'),
        ];
    }

    /**
     * Mutate form data before saving
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }

    /**
     * Get the page title
     */
    public function getTitle(): string
    {
        return 'Edit Indikator Kerusakan';
    }

    /**
     * Get the page heading
     */
    public function getHeading(): string
    {
        return 'Edit Indikator Kerusakan';
    }

    /**
     * Get the page subheading
     */
    public function getSubheading(): ?string
    {
        return 'Update template indikator kerusakan';
    }

    /**
     * Get redirect URL after save
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Get notification message after save
     */
    protected function getSavedNotificationTitle(): ?string
    {
        return 'Indikator kerusakan berhasil diupdate';
    }
}
