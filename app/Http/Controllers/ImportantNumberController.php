<?php

namespace App\Http\Controllers;

use App\Models\ImportantNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportantNumberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get important numbers with pagination
        $importantNumbers = DB::table('important_numbers')
            ->when($request->input('name'), function ($query, $name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('pages.important_number.index', compact('importantNumbers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.important_number.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:important_numbers,phone',
        ]);

        $data = $request->all();
        ImportantNumber::create($data);

        return redirect()->route('important-number.index')->with('success', 'Important number created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $importantNumber = ImportantNumber::findOrFail($id);
        return view('pages.important-number.show', compact('importantNumber'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $importantNumber = ImportantNumber::findOrFail($id);
        return view('pages.important_number.edit', compact('importantNumber'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:important_numbers,phone,' . $id,
        ]);

        $data = $request->all();
        $importantNumber = ImportantNumber::findOrFail($id);
        $importantNumber->update($data);

        return redirect()->route('important-number.index')->with('success', 'Important number updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $importantNumber = ImportantNumber::findOrFail($id);
        $importantNumber->delete();

        return redirect()->route('important-number.index')->with('success', 'Important number deleted successfully');
    }
}
