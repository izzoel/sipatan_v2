<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Convert damages from key-value structure to array of objects structure
     */
    public function up(): void
    {
        // Get all disaster identifications
        $identifications = DB::table('disaster_identifications')->get();

        foreach ($identifications as $identification) {
            if (!empty($identification->damages)) {
                $oldDamages = json_decode($identification->damages, true);

                // Check if it's the old structure (associative array)
                // Old structure: {"Rumah": "1000000", "Jembatan": "5000000"}
                // New structure: [{"item": "Rumah", "quantity": 1, "estimated_loss": 1000000}]

                if (is_array($oldDamages) && !empty($oldDamages)) {
                    // Check if it's old structure (has string keys, not numeric)
                    $firstKey = array_key_first($oldDamages);

                    // If first key is not numeric and doesn't have 'item' key, it's old structure
                    if (!is_numeric($firstKey) && !isset($oldDamages[$firstKey]['item'])) {
                        $newDamages = [];

                        foreach ($oldDamages as $itemName => $estimatedLoss) {
                            $newDamages[] = [
                                'item' => $itemName,
                                'quantity' => 1,
                                'estimated_loss' => (int) preg_replace('/[^0-9]/', '', $estimatedLoss)
                            ];
                        }

                        // Update the record with new structure
                        DB::table('disaster_identifications')
                            ->where('id', $identification->id)
                            ->update([
                                'damages' => json_encode($newDamages)
                            ]);
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     * Convert damages back from array of objects to key-value structure
     */
    public function down(): void
    {
        // Get all disaster identifications
        $identifications = DB::table('disaster_identifications')->get();

        foreach ($identifications as $identification) {
            if (!empty($identification->damages)) {
                $newDamages = json_decode($identification->damages, true);

                // Check if it's the new structure (array of objects)
                if (is_array($newDamages) && !empty($newDamages)) {
                    $firstItem = $newDamages[0] ?? null;

                    // If first item has 'item' key, it's new structure
                    if ($firstItem && isset($firstItem['item'])) {
                        $oldDamages = [];

                        foreach ($newDamages as $damage) {
                            $itemName = $damage['item'] ?? 'Unknown';
                            $estimatedLoss = $damage['estimated_loss'] ?? 0;
                            $oldDamages[$itemName] = (string) $estimatedLoss;
                        }

                        // Update the record with old structure
                        DB::table('disaster_identifications')
                            ->where('id', $identification->id)
                            ->update([
                                'damages' => json_encode($oldDamages)
                            ]);
                    }
                }
            }
        }
    }
};
