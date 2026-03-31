<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLogisticTransactionRequest;
use App\Models\LogisticTransaction;
use App\Models\LogisticsItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class LogisticTransactionController extends Controller
{
    /**
     * Display a listing of logistic transactions.
     */
    public function index(Request $request): JsonResponse
    {
        $query = LogisticTransaction::with(['items.logisticsItem', 'creator']);

        // Filter by logistics_item_id (check in items relationship)
        if ($request->has('logistics_item_id')) {
            $query->whereHas('items', function ($q) use ($request) {
                $q->where('logistics_item_id', $request->logistics_item_id);
            });
        }

        // Filter by type (in/out)
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Filter by reference
        if ($request->has('reference_type')) {
            $query->where('reference_type', $request->reference_type);
        }

        $transactions = $query->latest()->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Transactions retrieved successfully',
            'data' => $transactions
        ]);
    }

    /**
     * Store a newly created transaction with DB transaction and row locking.
     * This ensures stock updates are atomic and prevent race conditions.
     *
     * For 'in' transactions: Only 1 item allowed
     * For 'out' transactions: Multiple items allowed per KK
     */
    public function store(StoreLogisticTransactionRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['created_by'] = auth()->id();

            // Handle foto_ktp upload for 'out' transactions
            if ($data['type'] === 'out' && $request->hasFile('foto_ktp')) {
                $fotoKtpPath = $request->file('foto_ktp')->store('images/ktp-penerima-logistik', 'public');
                $data['foto_ktp'] = $fotoKtpPath;
            }

            // Handle multiple proof_images upload
            if ($request->hasFile('proof_images')) {
                $imagePaths = [];

                foreach ($request->file('proof_images') as $image) {
                    // Generate unique filename using ULID
                    $ulid = strtoupper(Str::ulid());
                    $extension = $image->getClientOriginalExtension();
                    $filename = $ulid . '.' . $extension;

                    // Store to public disk in logistics/transactions folder
                    $path = $image->storeAs('logistics/transactions', $filename, 'public');

                    // Add to array
                    $imagePaths[] = $path;
                }

                // Store as JSON array in database
                $data['proof_images'] = $imagePaths;
            }

            // Validate each item and update stock
            $itemsData = $data['items'];
            unset($data['items']); // Remove items from main data, will be created separately

            // Create the transaction record first
            $transaction = LogisticTransaction::create($data);

            $updatedStocks = [];

            // Process each item
            foreach ($itemsData as $itemData) {
                // Lock the logistics item row for update to prevent race conditions
                $item = LogisticsItem::lockForUpdate()->find($itemData['logistics_item_id']);

                if (!$item) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Logistics item not found: ' . $itemData['logistics_item_id']
                    ], 404);
                }

                // Check if item is expired
                if ($item->isExpired()) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot use expired item: ' . $item->name
                    ], 400);
                }

                // Calculate total price if not provided
                if (!isset($itemData['total_price']) && isset($itemData['unit_price'])) {
                    $itemData['total_price'] = $itemData['unit_price'] * $itemData['quantity'];
                }

                // Validate stock for 'out' transaction
                if ($data['type'] === 'out') {
                    if ($item->current_stock < $itemData['quantity']) {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'message' => "Insufficient stock for {$item->name}. Available: {$item->current_stock}, Requested: {$itemData['quantity']}"
                        ], 400);
                    }

                    // Deduct stock
                    $item->current_stock -= $itemData['quantity'];
                } else {
                    // Add stock for 'in' transaction
                    $item->current_stock += $itemData['quantity'];
                }

                // Save updated stock
                $item->updated_by = auth()->id();
                $item->save();

                $updatedStocks[] = [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'current_stock' => $item->current_stock
                ];

                // Create transaction item record
                $transaction->items()->create([
                    'logistics_item_id' => $itemData['logistics_item_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'] ?? null,
                    'total_price' => $itemData['total_price'] ?? null,
                ]);
            }

            DB::commit();

            $transaction->load(['items.logisticsItem', 'creator']);

            return response()->json([
                'success' => true,
                'message' => 'Transaction created successfully',
                'data' => $transaction,
                'updated_stocks' => $updatedStocks
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create transaction: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified transaction.
     */
    public function show(string $id): JsonResponse
    {
        $transaction = LogisticTransaction::with(['items.logisticsItem', 'creator'])
            ->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction retrieved successfully',
            'data' => $transaction
        ]);
    }

    /**
     * Update the specified transaction with DB transaction and row locking.
     * This reverses old stock changes and applies new ones atomically.
     */
    public function update(StoreLogisticTransactionRequest $request, string $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $transaction = LogisticTransaction::with('items')->find($id);

            if (!$transaction) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            $data = $request->validated();
            $data['updated_by'] = auth()->id();

            // Step 1: Reverse old stock changes
            foreach ($transaction->items as $oldItem) {
                $item = LogisticsItem::lockForUpdate()->find($oldItem->logistics_item_id);

                if ($item) {
                    // Reverse the stock changes
                    if ($transaction->type === 'in') {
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

            // Delete old transaction items
            $transaction->items()->delete();

            // Handle foto_ktp upload for 'out' transactions
            if ($data['type'] === 'out' && $request->hasFile('foto_ktp')) {
                // Delete old foto_ktp if exists
                if ($transaction->foto_ktp && Storage::exists('public/' . $transaction->foto_ktp)) {
                    Storage::delete('public/' . $transaction->foto_ktp);
                }
                $fotoKtpPath = $request->file('foto_ktp')->store('images/ktp-penerima-logistik', 'public');
                $data['foto_ktp'] = $fotoKtpPath;
            }

            // Handle multiple proof_images upload
            if ($request->hasFile('proof_images')) {
                // Delete old proof images if exists
                if ($transaction->proof_images) {
                    $oldImages = is_string($transaction->proof_images)
                        ? json_decode($transaction->proof_images, true)
                        : $transaction->proof_images;

                    if (is_array($oldImages)) {
                        foreach ($oldImages as $oldImage) {
                            if (Storage::disk('public')->exists($oldImage)) {
                                Storage::disk('public')->delete($oldImage);
                            }
                        }
                    }
                }

                $imagePaths = [];
                foreach ($request->file('proof_images') as $image) {
                    $ulid = strtoupper(Str::ulid());
                    $extension = $image->getClientOriginalExtension();
                    $filename = $ulid . '.' . $extension;
                    $path = $image->storeAs('logistics/transactions', $filename, 'public');
                    $imagePaths[] = $path;
                }

                $data['proof_images'] = $imagePaths;
            }

            // Step 2: Validate and apply new stock changes
            $itemsData = $data['items'];
            unset($data['items']);

            $updatedStocks = [];

            foreach ($itemsData as $itemData) {
                $item = LogisticsItem::lockForUpdate()->find($itemData['logistics_item_id']);

                if (!$item) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Logistics item not found: ' . $itemData['logistics_item_id']
                    ], 404);
                }

                // Check if item is expired
                if ($item->isExpired()) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot use expired item: ' . $item->name
                    ], 400);
                }

                // Calculate total price if not provided
                if (!isset($itemData['total_price']) && isset($itemData['unit_price'])) {
                    $itemData['total_price'] = $itemData['unit_price'] * $itemData['quantity'];
                }

                // Validate stock for 'out' transaction
                if ($data['type'] === 'out') {
                    if ($item->current_stock < $itemData['quantity']) {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'message' => "Insufficient stock for {$item->name}. Available: {$item->current_stock}, Requested: {$itemData['quantity']}"
                        ], 400);
                    }

                    $item->current_stock -= $itemData['quantity'];
                } else {
                    $item->current_stock += $itemData['quantity'];
                }

                $item->updated_by = auth()->id();
                $item->save();

                $updatedStocks[] = [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'current_stock' => $item->current_stock
                ];

                // Create new transaction item record
                $transaction->items()->create([
                    'logistics_item_id' => $itemData['logistics_item_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'] ?? null,
                    'total_price' => $itemData['total_price'] ?? null,
                ]);
            }

            // Update transaction record
            $transaction->update($data);

            DB::commit();

            $transaction->load(['items.logisticsItem', 'creator']);

            return response()->json([
                'success' => true,
                'message' => 'Transaction updated successfully',
                'data' => $transaction,
                'updated_stocks' => $updatedStocks
            ]);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to update transaction: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified transaction and reverse its stock changes.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $transaction = LogisticTransaction::with('items')->find($id);

            if (!$transaction) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            // Reverse stock changes before deleting
            foreach ($transaction->items as $item) {
                $logisticsItem = LogisticsItem::lockForUpdate()->find($item->logistics_item_id);

                if ($logisticsItem) {
                    // Reverse the stock changes
                    if ($transaction->type === 'in') {
                        // If it was stock in, subtract it back
                        $logisticsItem->current_stock -= $item->quantity;
                    } else {
                        // If it was stock out, add it back
                        $logisticsItem->current_stock += $item->quantity;
                    }

                    $logisticsItem->updated_by = auth()->id();
                    $logisticsItem->save();
                }
            }

            // Delete proof images from storage
            if ($transaction->proof_images) {
                $images = is_string($transaction->proof_images)
                    ? json_decode($transaction->proof_images, true)
                    : $transaction->proof_images;

                if (is_array($images)) {
                    foreach ($images as $image) {
                        if (Storage::disk('public')->exists($image)) {
                            Storage::disk('public')->delete($image);
                        }
                    }
                }
            }

            // Delete foto_ktp if exists
            if ($transaction->foto_ktp && Storage::disk('public')->exists($transaction->foto_ktp)) {
                Storage::disk('public')->delete($transaction->foto_ktp);
            }

            // Delete transaction items first (foreign key constraint)
            $transaction->items()->delete();

            // Delete the transaction
            $transaction->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction deleted successfully'
            ]);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete transaction: ' . $e->getMessage()
            ], 500);
        }
    }
}
