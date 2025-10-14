<?php
// app/Services/ActivityService.php
// Service layer for business logic (Optional but recommended)

namespace App\Services;

use App\Models\Activity;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActivityService
{
    public function createActivity(array $data): Activity
    {
        return DB::transaction(function () use ($data) {
            $data['status'] = 'pending';
            $data['created_by'] = Auth::id();

            $activity = Activity::create($data);

            $this->logActivity(
                $activity,
                null,
                'pending',
                null,
                $data['remarks'] ?? null
            );

            return $activity;
        });
    }

    public function updateActivity(Activity $activity, array $data): Activity
    {
        return DB::transaction(function () use ($activity, $data) {
            $previousStatus = $activity->status;
            $previousRemarks = $activity->remarks;

            $activity->update([
                'status' => $data['status'],
                'remarks' => $data['remarks'] ?? $activity->remarks,
                'updated_by' => Auth::id(),
            ]);

            $this->logActivity(
                $activity,
                $previousStatus,
                $data['status'],
                $previousRemarks,
                $data['remarks'] ?? null
            );

            return $activity->fresh();
        });
    }

    public function getDailyActivities(string $date)
    {
        return Activity::with([
            'activityType',
            'logs' => function($query) {
                $query->orderBy('logged_at', 'desc');
            },
            'logs.user'
        ])
        ->forDate($date)
        ->orderBy('created_at', 'asc')
        ->get();
    }

    public function getActivityStatistics(string $startDate, string $endDate): array
    {
        $stats = Activity::dateRange($startDate, $endDate)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "done" THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                COUNT(DISTINCT created_by) as unique_users
            ')
            ->first();

        $activityTypeStats = Activity::dateRange($startDate, $endDate)
            ->select('activity_type_id', DB::raw('COUNT(*) as count'))
            ->with('activityType')
            ->groupBy('activity_type_id')
            ->get();

        return [
            'summary' => $stats,
            'by_type' => $activityTypeStats,
        ];
    }

    private function logActivity(
        Activity $activity,
        ?string $previousStatus,
        string $newStatus,
        ?string $previousRemarks,
        ?string $newRemarks
    ): void {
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