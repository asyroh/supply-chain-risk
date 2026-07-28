<?php

namespace App\Http\Controllers;

use App\Models\WeatherLog;

class WeatherController extends Controller
{
    public function index()
    {
        $weatherLogs = WeatherLog::with('country')
            ->latest('recorded_at')
            ->paginate(10);

        return view('weather.index', compact('weatherLogs'));
    }

    public function sync(\App\Services\WeatherService $service)
    {
        return $service->sync();
    }
}