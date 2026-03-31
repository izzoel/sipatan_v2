<?php

namespace App\Http\Controllers;

use App\Models\SakuBook;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SakuBookController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $sakuBooks = DB::table('saku_books')
            ->when($request->input('name'), function ($query, $name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('pages.saku_book.index', compact('sakuBooks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //$users = DB::table('users')->get();
        return view('pages.saku_book.create',);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'file' => 'required|file|mimes:pdf|max:20480',
            'name' => 'required|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_buku_saku_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('files/saku-book', $filename, 'public');
            $data['file'] = $filePath;
        }


        SakuBook::create($data);

        return redirect()->route('saku-book.index')->with('success', 'Saku book created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $sakuBook = SakuBook::findOrFail($id);
        return view('pages.saku_book.show', compact('sakuBook'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $sakuBook = SakuBook::findOrFail($id);
        //$users = User::all();
        return view('pages.saku_book.edit', compact('sakuBook'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'file' => 'nullable|file|mimes:pdf|max:20480',
            'name' => 'required|string',
        ]);

        $data = $request->all();
        $sakuBook = SakuBook::findOrFail($id);

        if ($request->hasFile('file')) {
            if ($sakuBook->file) {
                Storage::disk('public')->delete($sakuBook->file);
            }

            $file = $request->file('file');
            $filename = time() . '_buku_saku_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('files/saku-book', $filename, 'public');
            $data['file'] = $filePath;
        }

        // Update data
        $sakuBook->update($data);

        return redirect()->route('saku-book.index')->with('success', 'Saku book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sakuBook = SakuBook::findOrFail($id);

        if ($sakuBook->file) {
            Storage::disk('public')->delete($sakuBook->file);
        }

        $sakuBook->delete();

        return redirect()->route('saku-book.index')->with('success', 'Saku book deleted successfully.');
    }
}
