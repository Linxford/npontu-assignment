{{-- resources/views/activities/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Activities Dashboard')

@section('content')
<!-- Enhanced Header Section -->
<div class="mb-8">
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-blue-600 rounded-2xl p-8 text-white shadow-2xl">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-4xl font-bold mb-2 animate-fade-in">
                    <i class="fas fa-tachometer-alt mr-3"></i>Activities Dashboard
                </h1>
                <p class="text-indigo-100 text-lg">Track and manage your daily activities</p>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                <form method="GET" class="flex items-center space-x-3 bg-white/20 backdrop-blur-sm rounded-xl px-4 py-2">
                    <i class="fas fa-calendar text-indigo-200"></i>
                    <label class="text-indigo-100 font-medium">Date:</label>
                    <input type="date" name="date" value="{{ $date }}" 
                           class="bg-white/20 border-0 text-white placeholder-indigo-200 rounded-lg px-3 py-1 focus:bg-white/30 focus:outline-none" 
                           onchange="this.form.submit()">
                </form>
                <button onclick="document.getElementById('createModal').classList.remove('hidden')" 
                        class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-6 py-3 rounded-xl transition-all duration-300 flex items-center space-x-2 animate-bounce-gentle">
                    <i class="fas fa-plus"></i>
                    <span>New Activity</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl shadow-xl p-6 border border-blue-200 hover:shadow-2xl transition-all duration-300 animate-slide-up">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-4 shadow-lg">
                    <i class="fas fa-tasks text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-blue-600 font-semibold text-sm uppercase tracking-wide">Total Activities</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $activities->count() }}</p>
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
                    <i class="fas fa-check text-white text-2xl"></i>
                </div>
                <div>
                    <p class="text-green-600 font-semibold text-sm uppercase tracking-wide">Completed</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $activities->where('status', 'done')->count() }}</p>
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
                    <p class="text-3xl font-bold text-gray-800">{{ $activities->where('status', 'pending')->count() }}</p>
                </div>
            </div>
            <div class="text-yellow-500">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activity Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Updated</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($activities as $activity)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">{{ $activity->activityType->name }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $activity->status === 'done' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($activity->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($activity->remarks, 50) }}</td>
                <td class="px-6 py-4 text-sm">{{ $activity->creator->name }}</td>
                <td class="px-6 py-4 text-sm">
                    @if($activity->updater)
                        {{ $activity->updater->name }}<br>
                        <span class="text-xs text-gray-500">{{ $activity->updated_at->format('h:i A') }}</span>
                    @else
                        -
                    @endif
                </td>
                <td class="px-6 py-4">
                    <button onclick="openUpdateModal({{ $activity->id }}, '{{ $activity->status }}', '{{ addslashes($activity->remarks) }}')"
                            class="text-indigo-600 hover:text-indigo-900">
                        <i class="fas fa-edit"></i> Update
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">No activities found for this date.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Create Activity Modal --}}
<div id="createModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <h3 class="text-lg font-bold mb-4">Create New Activity</h3>
        <form method="POST" action="{{ route('activities.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Activity Type</label>
                <select name="activity_type_id" required class="w-full border rounded px-3 py-2">
                    @foreach($activityTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                <input type="date" name="activity_date" value="{{ $date }}" required class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Remarks</label>
                <textarea name="remarks" rows="3" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('createModal').classList.add('hidden')" 
                        class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Create</button>
            </div>
        </form>
    </div>
</div>

{{-- Update Activity Modal --}}
<div id="updateModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <h3 class="text-lg font-bold mb-4">Update Activity</h3>
        <form id="updateForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                <select id="updateStatus" name="status" required class="w-full border rounded px-3 py-2">
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Remarks</label>
                <textarea id="updateRemarks" name="remarks" rows="3" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('updateModal').classList.add('hidden')" 
                        class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openUpdateModal(activityId, status, remarks) {
    document.getElementById('updateForm').action = `/activities/${activityId}`;
    document.getElementById('updateStatus').value = status;
    document.getElementById('updateRemarks').value = remarks;
    document.getElementById('updateModal').classList.remove('hidden');
}
</script>
@endsection