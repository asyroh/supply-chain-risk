<?php

namespace App\Services;

use App\Models\Country;
use App\Models\WeatherLog;
use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function sync()
    {
        set_time_limit(0);

        WeatherLog::truncate();

        $countries = Country::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        foreach ($countries as $country) {

            try {

                $response = Http::withoutVerifying()
                    ->timeout(30)
                    ->get(
                        'https://api.open-meteo.com/v1/forecast',
                        [
                            'latitude' => $country->latitude,
                            'longitude' => $country->longitude,
                            'current' => 'temperature_2m,wind_speed_10m',
                            'daily' => 'precipitation_sum',
                            'timezone' => 'auto',
                            'forecast_days' => 1,
                        ]
                    );

                if (!$response->successful()) {
                    continue;
                }

                $data = $response->json();

                WeatherLog::create([

                    'country_id' => $country->id,

                    'temperature' => $data['current']['temperature_2m'] ?? 0,

                    'wind_speed' => $data['current']['wind_speed_10m'] ?? 0,

                    'rainfall' => $data['daily']['precipitation_sum'][0] ?? 0,

                    'storm_risk' =>
                        (($data['current']['wind_speed_10m'] ?? 0) >= 35)
                        ||
                        (($data['daily']['precipitation_sum'][0] ?? 0) >= 50),

                    'recorded_at' => now(),

                ]);

            } catch (\Throwable $e) {

                continue;

            }

            usleep(250000);

        }

        return redirect('/weather');
    }
}