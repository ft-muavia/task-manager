@extends('layouts.main')

@section('title', 'Edit Task')

@section('content')

    <div class="max-w-100 bg-white p-6 rounded shadow">
        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf @method('PUT')

            <div class="mb-4">
                <label class="block font-medium mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}"
                    class="w-full border rounded px-3 py-2">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Description</label>
                <textarea name="description" rows="3"
                    class="w-full border rounded px-3 py-2">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date', $task->due_date) }}"
                    class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Priority *</label>
                <select name="priority" class="w-full border rounded px-3 py-2">
                    <option value="low" {{ $task->priority=='low'?'selected':'' }}>Low</option>
                    <option value="medium" {{ $task->priority=='medium'?'selected':'' }}>Medium</option>
                    <option value="high" {{ $task->priority=='high'?'selected':'' }}>High</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Status *</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="pending" {{ $task->status=='pending'?'selected':'' }}>Pending</option>
                    <option value="in_progress" {{ $task->status=='in_progress'?'selected':'' }}>In Progress</option>
                    <option value="completed" {{ $task->status=='completed'?'selected':'' }}>Completed</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">Update Task</button>
                <a href="{{ route('tasks.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded">Cancel</a>
            </div>
        </form>
    </div>

@endsection