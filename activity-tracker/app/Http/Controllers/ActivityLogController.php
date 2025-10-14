<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Activity;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request): View
    {
        $query = ActivityLog::with(['activity', 'teamMember', 'activity.activityType']);
        
        // Filter by activity
        if ($request->has('activity_id') && $request->activity_id) {
            $query->where('activity_id', $request->activity_id);
        }
        
        // Filter by team member
        if ($request->has('team_member_id') && $request->team_member_id) {
            $query->where('team_member_id', $request->team_member_id);
        }
        
        // Filter by action
        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }
        
        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        $logs = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get activities and team members for filters
        $activities = Activity::orderBy('title')->get();
        $teamMembers = TeamMember::orderBy('name')->get();
        
        return view('activity-logs.index', [
            'logs' => $logs,
            'activities' => $activities,
            'teamMembers' => $teamMembers,
            'filters' => $request->only(['activity_id', 'team_member_id', 'action', 'start_date', 'end_date']),
        ]);
    }

    /**
     * Display the specified activity log.
     */
    public function show(ActivityLog $activityLog): View
    {
        // Load relationships
        $activityLog->load(['activity', 'teamMember', 'activity.activityType', 'activity.teamMember']);
        
        return view('activity-logs.show', [
            'log' => $activityLog,
        ]);
    }

    /**
     * Display logs for a specific activity.
     */
    public function activityLogs(Activity $activity): View
    {
        // Load the activity with its relationships
        $activity->load(['teamMember', 'activityType']);
        
        // Get logs for this activity
        $logs = ActivityLog::where('activity_id', $activity->id)
            ->with('teamMember')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('activity-logs.activity', [
            'activity' => $activity,
            'logs' => $logs,
        ]);
    }

    /**
     * Display logs for a specific team member.
     */
    public function teamMemberLogs(TeamMember $teamMember): View
    {
        // Get logs created by this team member
        $createdLogs = ActivityLog::where('team_member_id', $teamMember->id)
            ->with(['activity', 'activity.activityType'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        // Get logs for activities assigned to this team member
        $activityIds = Activity::where('team_member_id', $teamMember->id)->pluck('id');
        
        $activityLogs = ActivityLog::whereIn('activity_id', $activityIds)
            ->with(['activity', 'teamMember', 'activity.activityType'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('activity-logs.team-member', [
            'teamMember' => $teamMember,
            'createdLogs' => $createdLogs,
            'activityLogs' => $activityLogs,
        ]);
    }
}