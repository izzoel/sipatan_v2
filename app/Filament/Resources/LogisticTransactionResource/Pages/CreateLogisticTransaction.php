<?php

namespace App\Filament\Resources\LogisticTransactionResource\Pages;

use App\Filament\Resources\LogisticTransactionResource;
use App\Models\LogisticsItem;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateLogisticTransaction extends CreateRecord
{
    protected static string $resource = LogisticTransactionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        // Note: total_price calculation now happens per item in the items array
        // Remove old single-item fields for new transactions
        unset($data['logistics_item_id'], $data['quantity'], $data['unit_price'], $data['total_price']);

        return $data;
    }

    protected function beforeCreate(): void
    {
        // Validate and update stock using DB transaction with row locking
        DB::beginTransaction();

        try {
            $data = $this->data;

            // Validate that items exist
            if (!isset($data['items']) || empty($data['items'])) {
                DB::rollBack();
                Notification::make()
                    ->title('Barang logistik tidak boleh kosong')
                    ->danger()
                    ->send();
                $this->halt();
            }

            // Validate each item and update stock
            foreach ($data['items'] as $itemData) {
                $item = LogisticsItem::lockForUpdate()->find($itemData['logistics_item_id']);

                if (!$item) {
                    DB::rollBack();
                    Notification::make()
                        ->title('Barang logistik tidak ditemukan')
                        ->danger()
                        ->send();
                    $this->halt();
                }

                // Check if expired
                if ($item->isExpired()) {
                    DB::rollBack();
                    Notification::make()
                        ->title('Tidak dapat menggunakan barang yang sudah expired')
                        ->body("Barang: {$item->name}")
                        ->danger()
                        ->send();
                    $this->halt();
                }

                // For OUT transactions, check stock availability
                if ($data['type'] === 'out') {
                    if ($item->current_stock < $itemData['quantity']) {
                        DB::rollBack();
                        Notification::make()
                            ->title('Stok tidak mencukupi')
                            ->body("Barang: {$item->name} - Tersedia: {$item->current_stock} {$item->unit}, Diminta: {$itemData['quantity']} {$item->unit}")
                            ->danger()
                            ->send();
                        $this->halt();
                    }

                    // Deduct stock
                    $item->current_stock -= $itemData['quantity'];
                } else {
                    // Add stock for IN transactions
                    $item->current_stock += $itemData['quantity'];
                }

                $item->updated_by = auth()->id();
                $item->save();
            }

            // Commit will happen automatically after record creation
        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()
                ->title('Transaksi gagal')
                ->body($e->getMessage())
                ->danger()
                ->send();
            $this->halt();
        }
    }

    protected function afterCreate(): void
    {
        // Commit the transaction
        DB::commit();

        $itemsCount = count($this->data['items'] ?? []);
        Notification::make()
            ->title('Transaksi berhasil disimpan')
            ->body("Berhasil menyimpan transaksi dengan {$itemsCount} barang")
            ->success()
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
