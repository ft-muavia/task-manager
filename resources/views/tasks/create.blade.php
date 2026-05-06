@extends('layouts.main')

@section('title', 'Add New Task')

@section('content')

    <div class="max-w-100 bg-white p-6 rounded shadow">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block font-medium mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title') }}"
                    class="w-full border rounded px-3 py-2">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Description</label>
                <textarea name="description" rows="3"
                    class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}"
                    class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Priority *</label>
                <select name="priority" class="w-full border rounded px-3 py-2">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Status *</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded">Save Task</button>
                <a href="{{ route('tasks.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded">Cancel</a>
            </div>
        </form>
    </div>

@endsection