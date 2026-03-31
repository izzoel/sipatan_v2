<?php

namespace App\Http\Controllers;

use App\Models\DisasterCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DisasterCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get disaster categories with pagination
        $disasterCategories = DB::table('disaster_categories')
            ->when($request->input('name'), function ($query, $name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('pages.disaster_categories.index', compact('disasterCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.disaster_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/disaster-categories', $filename, 'public');
            $data['image'] = $filePath;
        }

        // Store the data
        DisasterCategory::create($data);

        return redirect()->route('disaster-categories.index')->with('success', 'Disaster category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $disasterCategory = DisasterCategory::findOrFail($id);
        return view('pages.disaster_categories.show', compact('disasterCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $disasterCategory = DisasterCategory::findOrFail($id);
        return view('pages.disaster_categories.edit', compact('disasterCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        $data = $request->all();
        $disasterCategory = DisasterCategory::findOrFail($id);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($disasterCategory->image) {
                Storage::disk('public')->delete($disasterCategory->image);
            }

            // Upload new image
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/disaster-categories', $filename, 'public');
            $data['image'] = $filePath;
        }

        // Update data
        $disasterCategory->update($data);

        return redirect()->route('disaster-categories.index')->with('success', 'Disaster category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $disasterCategory = DisasterCategory::findOrFail($id);

        // Delete image if exists
        if ($disasterCategory->image) {
            Storage::disk('public')->delete($disasterCategory->image);
        }

        // Delete record
        $disasterCategory->delete();

        return redirect()->route('disaster-categories.index')->with('success', 'Disaster category deleted successfully.');
    }
}
