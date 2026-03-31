<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLogisticsItemRequest;
use App\Http\Requests\UpdateLogisticsItemRequest;
use App\Models\LogisticsItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LogisticsItemController extends Controller
{
    /**
     * Display a listing of logistics items.
     */
    public function index(Request $request): JsonResponse
    {
        $query = LogisticsItem::query();

        // Filter by expired status
        if ($request->has('expired')) {
            if ($request->expired === 'true' || $request->expired === '1') {
                $query->where('expired_date', '<', now());
            }
        }

        // Filter by expiring soon (within next 30 days)
        if ($request->has('expiring_soon')) {
            if ($request->expiring_soon === 'true' || $request->expiring_soon === '1') {
                $query->where('expired_date', '<=', now()->addDays(30))
                      ->where('expired_date', '>', now());
            }
        }

        // Filter by low stock
        if ($request->has('low_stock')) {
            if ($request->low_stock === 'true' || $request->low_stock === '1') {
                $query->whereColumn('current_stock', '<=', 'min_stock');
            }
        }

        // Search by name or code
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Logistics items retrieved successfully',
            'data' => $items
        ]);
    }

    /**
     * Store a newly created logistics item.
     */
    public function store(StoreLogisticsItemRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['current_stock'] = $data['initial_stock']; // Set current stock = initial stock

        $item = LogisticsItem::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Logistics item created successfully',
            'data' => $item
        ], 201);
    }

    /**
     * Display the specified logistics item.
     */
    public function show(string $id): JsonResponse
    {
        $item = LogisticsItem::with(['transactions' => function($query) {
            $query->latest()->limit(10);
        }])->find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Logistics item not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Logistics item retrieved successfully',
            'data' => $item
        ]);
    }

    /**
     * Update the specified logistics item.
     */
    public function update(UpdateLogisticsItemRequest $request, string $id): JsonResponse
    {
        $item = LogisticsItem::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Logistics item not found'
            ], 404);
        }

        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        $item->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Logistics item updated successfully',
            'data' => $item
        ]);
    }

    /**
     * Remove the specified logistics item.
     */
    public function destroy(string $id): JsonResponse
    {
        $item = LogisticsItem::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Logistics item not found'
            ], 404);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logistics item deleted successfully'
        ]);
    }

    /**
     * Get transactions for a specific logistics item.
     */
    public function transactions(string $id): JsonResponse
    {
        $item = LogisticsItem::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Logistics item not found'
            ], 404);
        }

        $transactions = $item->transactions()
            ->with('creator')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Transactions retrieved successfully',
            'data' => $transactions
        ]);
    }
}
