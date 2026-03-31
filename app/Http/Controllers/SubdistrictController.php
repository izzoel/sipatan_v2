<?php

namespace App\Http\Controllers;

use App\Models\Subdistrict;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubdistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $subdistricts = DB::table('subdistricts')->when($request->input('name'), function ($query, $name) {
            return $query->where('name', 'like', '%' . $name . '%');
        })
        ->orderBy('id', 'asc')
        ->paginate(20);
        return view('pages.subdistrict.index', compact('subdistricts'));
    }

    public function getVillages($subdistrictId)
    {
        $villages = Village::where('subdistrict_id', $subdistrictId)->get();
        return response()->json(['villages' => $villages]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.subdistrict.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Subdistrict::create($validated);

        return redirect()->route('subdistricts.index')->with('success', 'Subdistrict created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Subdistrict $subdistrict)
    {
        return view('subdistrict.show', compact('subdistrict'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subdistrict $subdistrict)
    {
        return view('pages.subdistrict.edit', compact('subdistrict'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subdistrict $subdistrict)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);

        $subdistrict->update($validated);

        return redirect()->route('subdistricts.index')->with('success', 'Subdistrict updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subdistrict $subdistrict)
    {

        $subdistrict->delete();

        return redirect()->route('subdistricts.index')->with('success', 'Subdistrict deleted successfully.');
    }
}
