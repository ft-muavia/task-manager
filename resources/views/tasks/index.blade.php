@extends('layouts.main')  {{-- #include <layouts/main> --}}

@section('title', 'My Tasks')  {{-- title wali jagah fill karo --}}

@section('content')  {{-- content wali jagah fill karo --}}

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('tasks.index') }}" class="flex gap-2 mb-4">
        <input type="text" name="search" placeholder="Search tasks..."
            value="{{ request('search') }}"
            class="border rounded px-3 py-2 w-64">

        <select name="status" class="border rounded px-3 py-2">
            <option value="">All Status</option>
            <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
            <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
        </select>

        <select name="priority" class="border rounded px-3 py-2">
            <option value="">All Priority</option>
            <option value="low" {{ request('priority')=='low'?'selected':'' }}>Low</option>
            <option value="medium" {{ request('priority')=='medium'?'selected':'' }}>Medium</option>
            <option value="high" {{ request('priority')=='high'?'selected':'' }}>High</option>
        </select>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>
        <a href="{{ route('tasks.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">Reset</a>
    </form>

    <a href="{{ route('tasks.create') }}" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">
        + Add New Task
    </a>

    <table class="w-full border rounded shadow text-sm mt-3">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Priority</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Due Date</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
            <tr class="border-t">
                <td class="p-3">{{ $task->title }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-white text-xs
                        {{ $task->priority == 'high' ? 'bg-red-500' : ($task->priority == 'medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                </td>
                <td class="p-3">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                <td class="p-3">{{ $task->due_date ?? '-' }}</td>
                <td class="p-3 flex gap-2">
                    <a href="{{ route('tasks.edit', $task) }}"
                        class="bg-blue-500 text-white px-3 py-1 rounded text-xs">Edit</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete?')"
                            class="bg-red-500 text-white px-3 py-1 rounded text-xs">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-4 text-center text-gray-500">No tasks found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $tasks->links() }}</div>

@endsection