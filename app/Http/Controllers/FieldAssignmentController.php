<?php

namespace App\Http\Controllers;

use App\Models\DisasterReport;
use App\Models\FieldAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldAssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get field assignments with pagination and optional search by title
        $fieldAssignments = FieldAssignment::with(['disasterReport', 'teamLeader'])
            ->when($request->input('title'), function ($query, $title) {
                return $query->whereHas('disasterReport', function ($q) use ($title) {
                    $q->where('title', 'like', '%' . $title . '%');
                });
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        // Load team members names for each assignment
        foreach ($fieldAssignments as $assignment) {
            //$members = is_array($assignment->team_member) ? $assignment->team_member : json_decode($assignment->team_member);
            $assignment->team_member_names = User::whereIn('id', $assignment->team_member)->pluck('name')->implode(', ');
        }

        return view('pages.field_assignments.index', compact('fieldAssignments'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $disasterReports = DisasterReport::all();
        $disasterReports = DisasterReport::orderBy('created_at', 'DESC')->get();
        $leaders = User::where('status', 'leader')->whereNotIn('roles', ['admin', 'super_admin'])->get();
        $members = User::where('status', 'member')->whereNotIn('roles', ['admin', 'super_admin'])->get();
        return view('pages.field_assignments.create', compact('disasterReports', 'leaders', 'members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'report_id' => 'required|exists:disaster_reports,id',
            'name' => 'required',
            'team_leader' => 'required|exists:users,id',
            'team_member' => 'required|array',
            'team_member.*' => 'exists:users,id',
            'equipment_description' => 'nullable|string',
            'feedback_report' => 'nullable|string',
            'status' => 'in:process,finish',
        ]);

        // Update disaster report status and admin ID
        $disasterReport = DisasterReport::findOrFail($request->report_id);
        $disasterReport->status = 'otw';
        $disasterReport->admin_id = Auth::id();
        $disasterReport->tim_id = $request->team_leader; // Set the leader as the team ID
        $disasterReport->save();

        // Create field assignment
        FieldAssignment::create([
            'report_id' => $request->report_id,
            'name' => $request->name,
            'team_leader' => $request->team_leader,
            'team_member' => json_encode(array_map('intval', $request->team_member)), // Convert to JSON
            //'team_member' => $request->team_member,
            'equipment_description' => $request->equipment_description,
            'feedback_report' => $request->feedback_report,
            'status' => 'process', // Default status
        ]);

        return redirect()->route('field-assignments.index')->with('success', 'Field assignment created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $fieldAssignment = FieldAssignment::with(['disasterReport', 'teamLeader'])->findOrFail($id);

        // Load team members names
        //$members = json_decode($fieldAssignment->team_member);
        $fieldAssignment->team_member_names = User::whereIn('id', $fieldAssignment->team_member)->pluck('name')->implode(', ');

        return view('pages.field_assignments.show', compact('fieldAssignment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $fieldAssignment = FieldAssignment::findOrFail($id);
        $disasterReports = DisasterReport::all();
        $leaders = User::where('status', 'leader')->whereNotIn('roles', ['admin', 'super_admin'])->get();
        $members = User::where('status', 'member')->whereNotIn('roles', ['admin', 'super_admin'])->get();
        return view('pages.field_assignments.edit', compact('fieldAssignment', 'disasterReports', 'leaders', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'report_id' => 'required|exists:disaster_reports,id',
            'name' => 'required',
            'team_leader' => 'required|exists:users,id',
            'team_member' => 'required|array',
            'team_member.*' => 'exists:users,id',
            'equipment_description' => 'nullable|string',
            'feedback_report' => 'nullable|string',
            'status' => 'in:process,finish',
        ]);

        // Update field assignment
        $fieldAssignment = FieldAssignment::findOrFail($id);
        $fieldAssignment->update([
            'report_id' => $request->report_id,
            'team_leader' => $request->team_leader,
            'team_member' => json_encode(array_map('intval', $request->team_member)), // Convert to JSON
            //'team_member' => $request->team_member,
            'equipment_description' => $request->equipment_description,
            'feedback_report' => $request->feedback_report,
            'status' => $request->status,
        ]);

        return redirect()->route('field-assignments.index')->with('success', 'Field assignment updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $fieldAssignment = FieldAssignment::findOrFail($id);
        $fieldAssignment->delete();

        return redirect()->route('field-assignments.index')->with('success', 'Field assignment deleted successfully');
    }
}
