<?php

namespace App\Http\Controllers;

use App\Models\DisasterCategory;
use App\Models\EarlyWarning;
use App\Models\Subdistrict;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EarlyWarningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get Early Warning with pagination and optional search by title
        $earlyWarnings = EarlyWarning::with(['disasterCategory', 'subdistricts'])
            ->when($request->input('title'), function ($query, $title) {
                return $query->where('title', 'like', '%' . $title . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(20);

           //dd($earlyWarnings);

        return view('pages.early_warning.index', compact('earlyWarnings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all disaster categories and subdistricts for the form dropdown
        $disasterCategories = DisasterCategory::all();
        $subdistricts = Subdistrict::all();

        return view('pages.early_warning.create', compact('disasterCategories', 'subdistricts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the input
        $request->validate([
            'title' => 'required|string|max:255',
            'disaster_category_id' => 'required|exists:disaster_categories,id',
            'subdistrict_id' => 'required|array',
            'subdistrict_id.*' => 'exists:subdistricts,id',
            'disaster_forecast_date' => 'required|date',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/early-warning', $filename, 'public');
            $data['image'] = $filePath;
        }

        // Convert subdistricts to affected locations
        $subdistrictIds = $request->input('subdistrict_id');
        $affectedLocations = Subdistrict::whereIn('id', $subdistrictIds)->pluck('name')->toArray();

        $data['affected_locations'] = implode(', ', $affectedLocations);

        // Store the data
        $earlyWarning = EarlyWarning::create($data);
        $earlyWarning->subdistricts()->attach($subdistrictIds);

        $title = "Peringatan Dini: " . $data['title'];
        $message = "Peringatan dini bencana di wilayah: " . implode(', ', $affectedLocations) . ". Harap tetap waspada.";
        $pushNotificationController = app(PushNotificationController::class);
        $pushNotificationController->sendNotificationToSubdistrictUsers($subdistrictIds, $title, $message);


        return redirect()->route('early-warning.index')->with('success', 'Early warning created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $earlyWarning = EarlyWarning::with(['disasterCategory', 'subdistricts'])->findOrFail($id);
        return view('pages.early_warning.show', compact('earlyWarning', 'earlyWarning->subdistrict_ids'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $earlyWarning = EarlyWarning::findOrFail($id);

        $disasterCategories = DisasterCategory::all();
        $subdistricts = Subdistrict::all();

        return view('pages.early_warning.edit', compact('earlyWarning', 'disasterCategories', 'subdistricts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        // Validate the input
        $request->validate([
            'title' => 'required|string|max:255',
            'disaster_category_id' => 'required|exists:disaster_categories,id',
            'subdistrict_id' => 'required|array',
            'subdistrict_id.*' => 'exists:subdistricts,id',
            'disaster_forecast_date' => 'required|date',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);



        $data = $request->all();
        $earlyWarning = EarlyWarning::findOrFail($id);
        $data = $request->except('subdistrict_id');

        if ($request->hasFile('image')) {
            if ($earlyWarning->image) {
                Storage::disk('public')->delete($earlyWarning->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/early-warning', $filename, 'public');
            $data['image'] = $filePath;
        }

        // Convert subdistricts to affected locations
        $subdistrictIds = $request->input('subdistrict_id');
        $affectedLocations = Subdistrict::whereIn('id', $subdistrictIds)->pluck('name')->toArray();
        $data['affected_locations'] = implode(', ', $affectedLocations);

        //dd($request->all());

        // Update the data
        try {
            $earlyWarning->update($data);
            $earlyWarning->subdistricts()->sync($subdistrictIds);
            return redirect()->route('early-warning.index')->with('success', 'Early warning updated successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Update failed: ' . $e->getMessage()]);
        }


        //return redirect()->route('early-warning.index')->with('success', 'Early warning updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $earlyWarning = EarlyWarning::findOrFail($id);
        if ($earlyWarning->image) {
            Storage::disk('public')->delete($earlyWarning->image);
        }
        $earlyWarning->delete();

        return redirect()->route('early-warning.index')->with('success', 'Early warning deleted successfully');
    }
}
