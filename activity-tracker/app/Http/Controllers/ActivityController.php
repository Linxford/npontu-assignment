<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityType;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));
        
        $activities = Activity::with(['activityType', 'creator', 'updater', 'logs.user'])
            ->forDate($date)
            ->orderBy('created_at', 'desc')
            ->get();

        $activityTypes = ActivityType::active()->get();

        return view('activities.index', compact('activities', 'activityTypes', 'date'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_type_id' => 'required|exists:activity_types,id',
            'activity_date' => 'required|date',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $validated['status'] = 'pending';
        $validated['created_by'] = Auth::id();

        $activity = Activity::create($validated);

        // Create initial log entry
        $this->createLog($activity, null, 'pending', null, $validated['remarks'] ?? null);

        return redirect()->route('activities.index', ['date' => $validated['activity_date']])
            ->with('success', 'Activity created successfully.');
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,done',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $previousStatus = $activity->status;
        $previousRemarks = $activity->remarks;

        $activity->update([
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? $activity->remarks,
            'updated_by' => Auth::id(),
        ]);

        // Create log entry
        $this->createLog(
            $activity, 
            $previousStatus, 
            $validated['status'],
            $previousRemarks,
            $validated['remarks'] ?? null
        );

        return redirect()->back()
            ->with('success', 'Activity updated successfully.');
    }

    public function dailyView(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));
        
        // Get all activities for the day with their update history
        $activities = Activity::with([
            'activityType',
            'logs' => function($query) {
                $query->orderBy('logged_at', 'desc');
            },
            'logs.user'
        ])
        ->forDate($date)
        ->orderBy('created_at', 'asc')
        ->get();

        // Group activities by status for summary
        $summary = [
            'total' => $activities->count(),
            'done' => $activities->where('status', 'done')->count(),
            'pending' => $activities->where('status', 'pending')->count(),
        ];

        return view('activities.daily-view', compact('activities', 'date', 'summary'));
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(7)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $status = $request->input('status');
        $activityTypeId = $request->input('activity_type_id');

        $query = Activity::with(['activityType', 'creator', 'updater', 'logs'])
            ->dateRange($startDate, $endDate);

        if ($status) {
            $query->byStatus($status);
        }

        if ($activityTypeId) {
            $query->where('activity_type_id', $activityTypeId);
        }

        $activities = $query->orderBy('activity_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $activityTypes = ActivityType::active()->get();

        // Generate statistics
        $stats = Activity::dateRange($startDate, $endDate)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "done" THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending
            ')
            ->first();

        return view('activities.reports', compact(
            'activities', 
            'activityTypes', 
            'startDate', 
            'endDate',
            'status',
            'activityTypeId',
            'stats'
        ));
    }

    private function createLog(Activity $activity, $previousStatus, $newStatus, $previousRemarks, $newRemarks)
    {
        $user = Auth::user();

        ActivityLog::create([
            'activity_id' => $activity->id,
            'user_id' => $user->id,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'previous_remarks' => $previousRemarks,
            'new_remarks' => $newRemarks,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'logged_at' => now(),
        ]);
    }
}