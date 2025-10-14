<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teamMembers = TeamMember::orderBy('name')->paginate(15);
        
        return view('team-members.index', [
            'teamMembers' => $teamMembers,
        ]);

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('team-members.create');

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:team_members',
            'role' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'skills' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        TeamMember::create($validated);

        return redirect()->route('team-members.index')
            ->with('success', 'Team member created successfully.');

    /**
     * Display the specified resource.
     */
    public function show(TeamMember $teamMember)
    {
        // Get activities for this team member
        $activities = $teamMember->activities()
            ->with('activityType')
            ->orderBy('start_time', 'desc')
            ->paginate(10);
        
        return view('team-members.show', [
            'teamMember' => $teamMember,
            'activities' => $activities,
        ]);

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeamMember $teamMember)
    {
        return view('team-members.edit', [
            'teamMember' => $teamMember,
        ]);

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TeamMember $teamMember)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:team_members,email,' . $teamMember->id,
            'role' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'skills' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $teamMember->update($validated);

        return redirect()->route('team-members.index')
            ->with('success', 'Team member updated successfully.');

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeamMember $teamMember)
    {
        // Check if there are any activities for this team member
        $activitiesCount = $teamMember->activities()->count();
        
        if ($activitiesCount > 0) {
            return redirect()->route('team-members.index')
                ->with('error', "Cannot delete team member. They have {$activitiesCount} activities associated with them.");
        }
        
        $teamMember->delete();

        return redirect()->route('team-members.index')
            ->with('success', 'Team member deleted successfully.');
    }
    
    /**
     * Toggle the active status of the specified team member.
     */
    public function toggleStatus(TeamMember $teamMember)
    {
        $teamMember->is_active = !$teamMember->is_active;
        $teamMember->save();

        $status = $teamMember->is_active ? 'activated' : 'deactivated';

        return redirect()->route('team-members.index')
            ->with('success', "Team member {$status} successfully.");
    }
}
