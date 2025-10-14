<?php

namespace App\Http\Controllers;

use App\Models\ActivityType;
use Illuminate\Http\Request;

class ActivityTypeController extends Controller
{
    public function index()
    {
        $activityTypes = ActivityType::withCount('activities')->paginate(15);
        return view('activity-types.index', compact('activityTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:activity_types',
            'description' => 'nullable|string|max:500',
        ]);

        ActivityType::create($validated);

        return redirect()->route('activity-types.index')
            ->with('success', 'Activity type created successfully.');
    }

    public function update(Request $request, ActivityType $activityType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:activity_types,name,' . $activityType->id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $activityType->update($validated);

        return redirect()->route('activity-types.index')
            ->with('success', 'Activity type updated successfully.');
    }
}