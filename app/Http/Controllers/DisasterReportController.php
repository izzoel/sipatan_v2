<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\DisasterReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DisasterReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get disaster reports with pagination
        $disasterReports = DB::table('disaster_reports')
            ->when($request->input('title'), function ($query, $title) {
                return $query->where('title', 'like', '%' . $title . '%');
            })
            ->orderByDesc('created_at')
            ->paginate(20);
        return view('pages.disaster_reports.index', compact('disasterReports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('pages.disaster_reports.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'admin_id' => 'nullable|exists:users,id',
            'tim_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'latlong' => 'required|string|max:255',
            // 'distance' => 'required|string|max:255',
            'location_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
            'status' => 'required|in:sent,accepted,otw,process,finish',
        ]);

        $data = $request->all();

        if (empty($data['user_id'])) {
            $data['user_id'] = Auth::user()->id;
        }

        // Store image if available
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/disaster-reports', $filename, 'public');
            $data['image'] = $filePath;
        }

        // get latitude and longitude from latlong
        [$latitude, $longitude] = explode(',', $data['latlong']);

        // get CompanyProfile
        $companyProfile = CompanyProfile::first();
        if ($companyProfile) {
            // calculate distance
            $data['distance'] = (new DisasterReport())->calculateDistance($latitude, $longitude, $companyProfile->latitude, $companyProfile->longitude);
        } else {
            $data['distance'] = '0'; // Atau nilai default lain jika tidak ada CompanyProfile
        }

        $data['status'] = 'sent';

        // Store the disaster report
        DisasterReport::create($data);

        return redirect()->route('disaster-reports.index')->with('success', 'Disaster report created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $disasterReport = DisasterReport::with(['user', 'admin', 'tim', 'fieldAssignments.teamLeader'])->findOrFail($id);

        // get name members
        $teamMembers = [];
        foreach ($disasterReport->fieldAssignments as $assignment) {
            $members = $assignment->getTeamMembersAttribute();
            $teamMembers = array_merge($teamMembers, $members);
        }
        $teamMembers = array_unique($teamMembers);

        return view('pages.disaster_reports.show', compact('disasterReport', 'teamMembers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $disasterReport = DisasterReport::findOrFail($id);
        $users = User::all();
        return view('pages.disaster_reports.edit', compact('disasterReport', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'admin_id' => 'nullable|exists:users,id',
            'tim_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'latlong' => 'required|string|max:255',
            'distance' => 'required|string|max:255',
            'location_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:6480',
            'status' => 'required|in:sent,accepted,otw,process,finish',
        ]);

        $disasterReport = DisasterReport::findOrFail($id);
        $data = $request->all();

        // Update image if a new one is uploaded
        if ($request->hasFile('image')) {
            if ($disasterReport->image) {
                Storage::disk('public')->delete($disasterReport->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/disaster-reports', $filename, 'public');
            $data['image'] = $filePath;
        }

        // Update the disaster report
        $disasterReport->update($data);

        return redirect()->route('disaster-reports.index')->with('success', 'Disaster report updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $disasterReport = DisasterReport::findOrFail($id);

        // Delete image if it exists
        if ($disasterReport->image) {
            Storage::disk('public')->delete($disasterReport->image);
        }

        $disasterReport->delete();

        return redirect()->route('disaster-reports.index')->with('success', 'Disaster report deleted successfully');
    }
}
