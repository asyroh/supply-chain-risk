<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\WeatherLog;
use App\Models\ExchangeRate;
use App\Models\RiskScore;

class ComparisonController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('country_name')->get();

        return view('comparison.index', compact('countries'));
    }

    public function show($id)
    {
        $country = Country::findOrFail($id);

        $weather = WeatherLog::where('country_id', $id)
            ->latest('recorded_at')
            ->first();

        $currency = ExchangeRate::where('country_id', $id)
            ->latest('recorded_at')
            ->first();

        $risk = RiskScore::where('country_id', $id)->first();

        return response()->json([
            'country' => $country->country_name,
            'flag' => $country->flag,
            'region' => $country->region,
            'capital' => $country->capital,

            'temperature' => $weather?->temperature ?? 0,
            'wind' => $weather?->wind_speed ?? 0,
            'rainfall' => $weather?->rainfall ?? 0,

            'currency' => $currency?->target_currency ?? $country->currency_code,
            'exchange_rate' => $currency?->exchange_rate ?? 0,

            'gdp' => $country->gdp ?? 0,
            'inflation' => $country->inflation ?? 0,
            'exports' => $country->exports ?? 0,
            'imports' => $country->imports ?? 0,

            'weather_score' => $risk?->weather_score ?? 0,
            'inflation_score' => $risk?->inflation_score ?? 0,
            'currency_score' => $risk?->currency_score ?? 0,
            'news_score' => $risk?->news_score ?? 0,
            'risk' => $risk?->total_score ?? 0,
            'risk_level' => $risk?->risk_level ?? 'Low',
        ]);
    }
}