<?php

namespace App\Http\Controllers;

use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VillageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $villages = Village::with('subdistrict')
        ->when($request->input('name'), function ($query, $name) {
            return $query->where('name', 'like', '%' . $name . '%');
        })
        ->orderBy('id', 'asc')
        ->paginate(20);

        return view('pages.village.index', compact('villages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subdistricts = DB::table('subdistricts')->get();
        return view('pages.village.create', compact('subdistricts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subdistrict_id' => 'required|exists:subdistricts,id',
        ]);

        Village::create($validated);

        return redirect()->route('villages.index')->with('success', 'Village created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Village $village)
    {
        return view('pages.village.show', compact('village'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Village $village)
    {
        $subdistricts = DB::table('subdistricts')->get();
        return view('pages.village.edit', compact('village', 'subdistricts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Village $village)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'subdistrict_id' => 'sometimes|required|exists:subdistricts,id',
        ]);

        $village->update($validated);

        return redirect()->route('villages.index')->with('success', 'Village updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Village $village)
    {
        $village->delete();

        return redirect()->route('villages.index')->with('success', 'Village deleted successfully.');
    }
}
