<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EarlyWarning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EarlyWarningController extends Controller
{
    /**
     * Get the latest 2 Early Warning based on user's subdistrict
     */
    public function getLatestWarning()
    {
        $user = Auth::user();

        if (!$user || !$user->subdistrict_id) {
            return response()->json([
                'success' => false,
                'message' => 'User subdistrict not found',
                'data' => []
            ], 400);
        }

        $latestWarning = EarlyWarning::whereHas('subdistricts', function ($query) use ($user) {
            $query->where('subdistricts.id', $user->subdistrict_id);
        })
        ->orderBy('created_at', 'desc')
        ->take(2)
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Early warning latest successfully',
            'data' => $latestWarning
        ], 200);
    }

    /**
     * Get all Early Warning based on user's subdistrict
     */
    public function getAllWarning()
    {
        $user = Auth::user();

        if (!$user || !$user->subdistrict_id) {
            return response()->json([
                'success' => false,
                'message' => 'User subdistrict not found',
                'data' => []
            ], 400);
        }

        $allWarning = EarlyWarning::whereHas('subdistricts', function ($query) use ($user) {
            $query->where('subdistricts.id', $user->subdistrict_id);
        })
        ->orderBy('created_at', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Early warning list successfully',
            'data' => $allWarning
        ], 200);
    }
}
