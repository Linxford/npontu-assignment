{{-- resources/views/activities/daily-view.blade.php --}}
@extends('layouts.app')

@section('title', 'Daily Activity View')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-3xl font-bold text-gray-800">Daily Activity View</h1>
        <form method="GET" class="flex items-center space-x-2">
            <label class="text-gray-700 font-medium">Date:</label>
            <input type="date" name="date" value="{{ $date }}" class="border rounded px-3 py-2" onchange="this.form.submit()">
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-gray-600 text-sm">Pending</p>
            <p class="text-3xl font-bold text-yellow-600">{{ $summary['pending'] }}</p>
        </div>
    </div>
</div>

<div class="space-y-6">
    @forelse($activities as $activity)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">{{ $activity->activityType->name }}</h3>
                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $activity->status === 'done' ? 'bg-green-400 text-green-900' : 'bg-yellow-400 text-yellow-900' }}">
                    {{ ucfirst($activity->status) }}
                </span>
            </div>
        </div>

        <div class="p-6">
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-1">Current Remarks:</p>
                <p class="text-gray-800">{{ $activity->remarks ?: 'No remarks provided' }}</p>
            </div>

            <div class="border-t pt-4">
                <h4 class="font-semibold text-gray-700 mb-3 flex items-center">
                    <i class="fas fa-history mr-2 text-indigo-600"></i>
                    Update History
                </h4>
                
                @if($activity->logs->count() > 0)
                <div class="space-y-3">
                    @foreach($activity->logs as $log)
                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 {{ $log->new_status === 'done' ? 'border-green-500' : 'border-yellow-500' }}">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $log->user_name }}</p>
                                <p class="text-sm text-gray-600">{{ $log->user_email }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-700">{{ $log->logged_at->format('h:i A') }}</p>
                                <p class="text-xs text-gray-500">{{ $log->logged_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        <div class="mt-2">
                            <p class="text-sm text-gray-600">
                                Status: 
                                @if($log->previous_status)
                                    <span class="font-medium">{{ ucfirst($log->previous_status) }}</span>
                                    <i class="fas fa-arrow-right mx-1"></i>
                                @endif
                                <span class="font-medium text-{{ $log->new_status === 'done' ? 'green' : 'yellow' }}-600">
                                    {{ ucfirst($log->new_status) }}
                                </span>
                            </p>
                            
                            @if($log->new_remarks)
                            <p class="text-sm text-gray-700 mt-1">
                                <span class="font-medium">Remarks:</span> {{ $log->new_remarks }}
                            </p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-sm">No updates yet</p>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
        <p class="text-gray-600 text-lg">No activities found for {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</p>
    </div>
    @endforelse
</div>

<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
    <p class="text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        <strong>Handover Note:</strong> This view shows all activities and their complete update history for the selected date. 
        Use this information to understand what has been completed and what remains pending for the next shift.
    </p>
</div>
@endsection