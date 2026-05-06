@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">

        <div class="bg-blue-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $stats['total'] }}</p>
            <p class="text-sm mt-1">Total Tasks</p>
        </div>

        <div class="bg-green-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $stats['completed'] }}</p>
            <p class="text-sm mt-1">Completed</p>
        </div>

        <div class="bg-yellow-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $stats['pending'] }}</p>
            <p class="text-sm mt-1">Pending</p>
        </div>

        <div class="bg-purple-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $stats['inprogress'] }}</p>
            <p class="text-sm mt-1">In Progress</p>
        </div>

        <div class="bg-red-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $stats['overdue'] }}</p>
            <p class="text-sm mt-1">Overdue</p>
        </div>

    </div>

    {{-- Recent Tasks --}}
    <div class="bg-white rounded shadow p-4">
        <h3 class="font-bold text-lg mb-3">Recent Tasks</h3>

        @forelse($recentTasks as $task)
        <div class="flex justify-between items-center border-b py-2">
            <span>{{ $task->title }}</span>
            <div class="flex gap-2">
                <span class="px-2 py-1 rounded text-white text-xs
                    {{ $task->priority == 'high' ? 'bg-red-500' : ($task->priority == 'medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
                    {{ ucfirst($task->priority) }}
                </span>
                <span class="px-2 py-1 rounded bg-gray-200 text-xs">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>
            </div>
        </div>
        @empty
            <p class="text-gray-500">No tasks yet. <a href="{{ route('tasks.create') }}" class="text-blue-500">Add one!</a></p>
        @endforelse

        <a href="{{ route('tasks.index') }}" class="text-blue-500 text-sm mt-3 inline-block">
            View All Tasks →
        </a>
    </div>

@endsection