@extends('layouts.main')

@section('title', 'Admin Panel')

@section('content')

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $totalUsers }}</p>
            <p class="text-sm mt-1">Total Users</p>
        </div>
        <div class="bg-green-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $totalTasks }}</p>
            <p class="text-sm mt-1">Total Tasks</p>
        </div>
        <div class="bg-yellow-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $completedTasks }}</p>
            <p class="text-sm mt-1">Completed Tasks</p>
        </div>
        <div class="bg-red-500 text-white rounded shadow p-4 text-center">
            <p class="text-3xl font-bold">{{ $pendingTasks }}</p>
            <p class="text-sm mt-1">Pending Tasks</p>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Users Table --}}
    <div class="bg-white rounded shadow p-4">
        <h3 class="font-bold text-lg mb-4">All Users</h3>

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Role</th>
                    <th class="p-3 text-left">Tasks</th>
                    <th class="p-3 text-left">Joined</th>
                    <th class="p-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-t">
                    <td class="p-3">{{ $user->name }}</td>
                    <td class="p-3">{{ $user->email }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-white text-xs
                            {{ $user->role === 'admin' ? 'bg-purple-500' : 'bg-gray-400' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="p-3">{{ $user->tasks_count }}</td>
                    <td class="p-3">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="p-3">
                        @if($user->role !== 'admin')
                        <form method="POST" action="{{ route('admin.deleteUser', $user) }}">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete {{ $user->name }}?')"
                                class="bg-red-500 text-white px-3 py-1 rounded text-xs">
                                Delete
                            </button>
                        </form>
                        @else
                            <span class="text-gray-400 text-xs">Protected</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection