<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Village;
use Illuminate\Http\Request;

class VillageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil subdistrict_id dari request
        $subdistrictId = $request->input('subdistrict_id');

        // Validasi jika subdistrict_id tidak ada
        if (!$subdistrictId) {
            return response()->json([
                'success' => false,
                'message' => 'Subdistrict ID is required'
            ], 400);
        }

        // Ambil villages berdasarkan subdistrict_id
        $villages = Village::with('subdistrict')->where('subdistrict_id', $subdistrictId)->get();

        // Cek jika villages kosong
        if ($villages->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Villages not found for the given subdistrict'
            ], 404);
        }

        // Kembalikan response sukses dengan data villages
        return response()->json([
            'success' => true,
            'message' => 'Villages List Successfully',
            'data' => $villages
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
