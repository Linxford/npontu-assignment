{{-- resources/views/activities/reports.blade.php --}}
@extends('layouts.app')

@section('title', 'Activity Reports')

@section('content')
<!-- Enhanced Header Section -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 rounded-2xl p-8 text-white shadow-2xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-4xl font-bold mb-2 animate-fade-in">
                    <i class="fas fa-chart-bar mr-3"></i>Activity Reports
                </h1>
                <p class="text-purple-100 text-lg">Analyze and filter your activity data</p>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Filter Form -->
<div class="bg-white rounded-2xl shadow-xl p-8 mb-8 border border-gray-100">
    <div class="flex items-center mb-6">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl p-3 mr-4">
            <i class="fas fa-filter text-white text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Filter Reports</h2>
    </div>
    
    <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-6">
        <div class="space-y-2">
            <label class="block text-gray-700 font-semibold text-sm">Start Date</label>
            <input type="date" name="start_date" value="{{ $startDate }}" 
                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300">
        </div>
        <div class="space-y-2">
            <label class="block text-gray-700 font-semibold text-sm">End Date</label>
            <input type="date" name="end_date" value="{{ $endDate }}" 
                   class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300">
        </div>
        <div class="space-y-2">
            <label class="block text-gray-700 font-semibold text-sm">Status</label>
            <select name="status" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300">
                <option value="">All Statuses</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="done" {{ $status === 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>
        <div class="space-y-2">
            <label class="block text-gray-700 font-semibold text-sm">Activity Type</label>
            <select name="activity_type_id" class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300">
                <option value="">All Types</option>
                @foreach($activityTypes as $type)
                    <option value="{{ $type->id }}" {{ $activityTypeId == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl">
                <i class="fas fa-search"></i>
                <span>Search</span>
            </button>
        </div>
    </form>
</div>

<!-- Enhanced Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl shadow-xl p-6 border border-blue-200 hover:shadow-2xl transition-all duration-300 animate-slide-up">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-4 shadow-lg">
                    <i class="fas fa-chart-pie text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide">Total Activities</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats->total }}</p>
                </div>
            </div>
            <div class="text-blue-500">
                <i class="fas fa-chart-line text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-2xl shadow-xl p-6 border border-green-200 hover:shadow-2xl transition-all duration-300 animate-slide-up" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-4 shadow-lg">
                    <i class="fas fa-check-circle text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-green-600 font-semibold text-sm uppercase tracking-wide">Completed</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats->completed }}</p>
                </div>
            </div>
            <div class="text-green-500">
                <i class="fas fa-trophy text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-yellow-50 to-amber-100 rounded-2xl shadow-xl p-6 border border-yellow-200 hover:shadow-2xl transition-all duration-300 animate-slide-up" style="animation-delay: 0.2s">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-br from-yellow-500 to-amber-600 rounded-2xl p-4 shadow-lg">
                    <i class="fas fa-clock text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-yellow-600 font-semibold text-sm uppercase tracking-wide">Pending</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats->pending }}</p>
                </div>
            </div>
            <div class="text-yellow-500">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
        </div>
    </div>
</div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h3 class="text-lg font-semibold text-gray-800">Activity History</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activity Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Updated By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Updates Count</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($activities as $activity)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        {{ $activity->activity_date->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-medium">{{ $activity->activityType->name }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full {{ $activity->status === 'done' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($activity->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ Str::limit($activity->remarks, 60) }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        {{ $activity->creator->name }}
                        <br>
                        <span class="text-xs text-gray-500">{{ $activity->created_at->format('h:i A') }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($activity->updater)
                            {{ $activity->updater->name }}
                            <br>
                            <span class="text-xs text-gray-500">{{ $activity->updated_at->format('h:i A') }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-indigo-100 text-indigo-800 rounded-full text-sm font-semibold">
                            {{ $activity->logs->count() }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-search text-4xl mb-2"></i>
                        <p>No activities found matching your criteria.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($activities->hasPages())
    <div class="px-6 py-4 bg-gray-50 border-t">
        {{ $activities->links() }}
    </div>
    @endif
</div>
@endsection