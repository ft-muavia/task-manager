@extends('layouts.main')

@section('title', 'My Profile')

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- Success Message --}}
    @if(session('status') === 'profile-updated')
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            Profile updated successfully!
        </div>
    @endif

    <div class="bg-white rounded shadow p-6">

        {{-- Profile Photo --}}
        <div class="text-center mb-6">
            @if(auth()->user()->photo)
                <img src="{{ Storage::url(auth()->user()->photo) }}"
                    class="w-24 h-24 rounded-full mx-auto object-cover border-4 border-blue-400">
            @else
                <div class="w-24 h-24 rounded-full mx-auto bg-blue-500 flex items-center justify-center text-white text-3xl font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif
            <p class="text-gray-500 text-sm mt-2">Profile Photo</p>
        </div>

        {{-- Update Form --}}
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PATCH')

            <div class="mb-4">
                <label class="block font-medium mb-1">Name *</label>
                <input type="text" name="name"
                    value="{{ old('name', auth()->user()->name) }}"
                    class="w-full border rounded px-3 py-2">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Email *</label>
                <input type="email" name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    class="w-full border rounded px-3 py-2">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Profile Photo</label>
                <input type="file" name="photo" accept="image/*"
                    class="w-full border rounded px-3 py-2">
                @error('photo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded w-full">
                Update Profile
            </button>
        </form>

    </div>

    {{-- Change Password --}}
    <div class="bg-white rounded shadow p-6 mt-4">
        <h3 class="font-bold text-lg mb-4">Change Password</h3>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf @method('PUT')

            <div class="mb-4">
                <label class="block font-medium mb-1">Current Password</label>
                <input type="password" name="current_password"
                    class="w-full border rounded px-3 py-2">
                @error('current_password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">New Password</label>
                <input type="password" name="password"
                    class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Confirm New Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded w-full">
                Change Password
            </button>
        </form>
    </div>

</div>

@endsection