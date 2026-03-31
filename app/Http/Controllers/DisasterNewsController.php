<?php

namespace App\Http\Controllers;

use App\Models\DisasterNews;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DisasterNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //get disaster news with pagination
        $disasterNews = DB::table('disaster_news')
            ->when($request->input('title'), function ($query, $title) {
                return $query->where('title', 'like', '%' . $title . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(20);
        return view('pages.disaster_news.index', compact('disasterNews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.disaster_news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate input
        $request->validate([
            'title' => 'required|string|max:255',
            'disaster_date' => 'required|date',
            'disaster_location' => 'required|string|max:255',
            'sub_description' => 'required|string|max:500',
            'description' => 'required|string',
            'news_source' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/disaster-news', $filename, 'public');
            $data['image'] = $filePath;
        }

        //store the data
        $disasterNews = DisasterNews::create($data);

        $notificationController = app(PushNotificationController::class);
        $notificationController->sendNotificationToUsers(
            $disasterNews->title,
            $disasterNews->sub_description
        );

        return redirect()->route('disaster-news.index')->with('success', 'Disaster news created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $disasterNews = DisasterNews::findOrFail($id);
        return view('pages.disaster_news.show', compact('disasterNews'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $disasterNews = DisasterNews::findOrFail($id);

        $disasterNews->disaster_date = Carbon::parse($disasterNews->disaster_date);
        return view('pages.disaster_news.edit', compact('disasterNews'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //validate input
        $request->validate([
            'title' => 'required|string|max:255',
            'disaster_date' => 'required|date',
            'disaster_location' => 'required|string|max:255',
            'sub_description' => 'required|string|max:500',
            'description' => 'required|string',
            'news_source' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
        ]);

        $data = $request->all();

        $disasterNews = DisasterNews::findOrFail($id);

        if ($request->hasFile('image')) {

            if ($disasterNews->image) {
                Storage::disk('public')->delete($disasterNews->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/disaster-news', $filename, 'public');
            $data['image'] = $filePath;
        }

        //update the data

        $disasterNews->update($data);

        return redirect()->route('disaster-news.index')->with('success', 'Disaster news updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $disasterNews = DisasterNews::findOrFail($id);
        if ($disasterNews->image) {
            Storage::disk('public')->delete($disasterNews->image);
        }
        $disasterNews->delete();

        return redirect()->route('disaster-news.index')->with('success', 'Disaster news deleted successfully');
    }
}
