<?php

namespace App\Filament\Resources\LogisticTransactionResource\Pages;

use App\Filament\Resources\LogisticTransactionResource;
use App\Models\LogisticsItem;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditLogisticTransaction extends EditRecord
{
    protected static string $resource = LogisticTransactionResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Store original data for stock reversal
        $this->originalData = $data;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }

    protected function beforeSave(): void
    {
        // Handle stock changes using DB transaction with row locking
        DB::beginTransaction();

        try {
            $newData = $this->data;
            $record = $this->record;

            // Validate that items exist
            if (!isset($newData['items']) || empty($newData['items'])) {
                DB::rollBack();
                Notification::make()
                    ->title('Barang logistik tidak boleh kosong')
                    ->danger()
                    ->send();
                $this->halt();
            }

            // Step 1: Reverse old stock changes
            foreach ($record->items as $oldItem) {
                $item = LogisticsItem::lockForUpdate()->find($oldItem->logistics_item_id);

                if ($item) {
                    // Reverse the stock changes
                    if ($record->type === 'in') {
                        // If it was stock in, subtract it back
                        $item->current_stock -= $oldItem->quantity;
                    } else {
                        // If it was stock out, add it back
                        $item->current_stock += $oldItem->quantity;
                    }

                    $item->updated_by = auth()->id();
                    $item->save();
                }
            }

            // Step 2: Apply new stock changes
            foreach ($newData['items'] as $itemData) {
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
                if ($newData['type'] === 'out') {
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

            // Commit will happen automatically after record save
        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()
                ->title('Update transaksi gagal')
                ->body($e->getMessage())
                ->danger()
                ->send();
            $this->halt();
        }
    }

    protected function afterSave(): void
    {
        // Commit the transaction
        DB::commit();

        $itemsCount = count($this->data['items'] ?? []);
        Notification::make()
            ->title('Transaksi berhasil diupdate')
            ->body("Berhasil mengupdate transaksi dengan {$itemsCount} barang")
            ->success()
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Hapus Transaksi Logistik')
                ->modalDescription('Apakah Anda yakin ingin menghapus transaksi ini? Stok barang akan dikembalikan sesuai dengan transaksi.')
                ->modalSubmitActionLabel('Ya, Hapus')
                ->before(function ($record) {
                    DB::beginTransaction();
                    try {
                        // Reverse stock changes before deleting
                        foreach ($record->items as $item) {
                            $logisticsItem = LogisticsItem::lockForUpdate()->find($item->logistics_item_id);

                            if ($logisticsItem) {
                                // Reverse the stock changes
                                if ($record->type === 'in') {
                                    $logisticsItem->current_stock -= $item->quantity;
                                } else {
                                    $logisticsItem->current_stock += $item->quantity;
                                }

                                $logisticsItem->updated_by = auth()->id();
                                $logisticsItem->save();
                            }
                        }

                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        throw $e;
                    }
                }),
            \Filament\Actions\ViewAction::make(),
        ];
    }
}
