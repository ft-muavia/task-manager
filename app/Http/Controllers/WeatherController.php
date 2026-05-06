<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index()
    {
        return view('weather.index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:100'
        ]);

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q'     => $request->city,
            'appid' => env('OPENWEATHER_API_KEY'),
            'units' => 'metric'
        ]);

        if ($response->failed() || isset($response->json()['cod']) && $response->json()['cod'] == '404') {
            return back()->with('error', 'City not found! Please try again.');
        }

        $weather = $response->json();

        return view('weather.index', compact('weather'));
    }
}