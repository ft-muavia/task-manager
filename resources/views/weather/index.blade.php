@extends('layouts.main')

@section('title', 'Weather Search')

@section('content')

    <div class="max-w-xl mx-auto">

        {{-- Search Form --}}
        <div class="bg-white rounded shadow p-6 mb-6">
            <h3 class="font-bold text-lg mb-4">🌤 Search Weather by City</h3>

            <form method="POST" action="{{ route('weather.search') }}" class="flex gap-2">
                @csrf
                <input type="text" name="city" placeholder="Enter city name e.g. Lahore"
                    value="{{ old('city') }}"
                    class="w-full border rounded px-3 py-2">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">
                    Search
                </button>
            </form>

            {{-- Error --}}
            @if(session('error'))
                <p class="text-red-500 mt-3">{{ session('error') }}</p>
            @endif

            @error('city')
                <p class="text-red-500 mt-3">{{ $message }}</p>
            @enderror
        </div>

        {{-- Weather Result --}}
        @isset($weather)
        <div class="bg-blue-500 text-white rounded shadow p-6 text-center">

            <h2 class="text-3xl font-bold">
                {{ $weather['name'] }}, {{ $weather['sys']['country'] }}
            </h2>

            <p class="text-6xl font-bold my-4">
                {{ round($weather['main']['temp']) }}°C
            </p>

            <p class="text-xl capitalize mb-4">
                {{ $weather['weather'][0]['description'] }}
            </p>

            <div class="grid grid-cols-3 gap-4 mt-4 bg-blue-600 rounded p-4">
                <div>
                    <p class="text-2xl font-bold">{{ $weather['main']['humidity'] }}%</p>
                    <p class="text-sm">Humidity</p>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $weather['wind']['speed'] }} m/s</p>
                    <p class="text-sm">Wind Speed</p>
                </div>
                <div>
                    <p class="text-2xl font-bold">{{ $weather['main']['feels_like'] }}°C</p>
                    <p class="text-sm">Feels Like</p>
                </div>
            </div>

        </div>
        @endisset

    </div>

@endsection