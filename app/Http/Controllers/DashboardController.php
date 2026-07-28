<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\WeatherLog;
use App\Models\ExchangeRate;
use App\Models\News;
use App\Models\RiskScore;
use App\Models\Port;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $countryCount = Country::count();
        $weatherCount = WeatherLog::count();
        $currencyCount = ExchangeRate::count();
        $newsCount = News::count();

        $low = RiskScore::where('risk_level','Low')->count();
        $medium = RiskScore::where('risk_level','Medium')->count();
        $high = RiskScore::where('risk_level','High')->count();

        $topRisks = RiskScore::with('country')
            ->orderByDesc('total_score')
            ->take(5)
            ->get();

        $chartRisk = RiskScore::with('country')
            ->orderByDesc('total_score')
            ->take(10)
            ->get();

        $latestNews = News::latest('published_at')
            ->take(5)
            ->get();

        $latestCurrencies = ExchangeRate::with('country')
            ->latest('recorded_at')
            ->take(5)
            ->get();

        $latestWeather = WeatherLog::with('country')
            ->latest('recorded_at')
            ->take(5)
            ->get();

        $averageRisk = \App\Models\RiskScore::avg('total_score');

        $highestRisk = \App\Models\RiskScore::with('country')
            ->orderByDesc('total_score')
            ->first();

        $lowRiskCount = \App\Models\RiskScore::where('risk_level','Low')->count();

        $highRiskCount = \App\Models\RiskScore::where('risk_level','High')->count();

        $totalRisk = RiskScore::count();

        $riskPercentage = $totalRisk > 0
            ? round(($highRiskCount / $totalRisk) * 100)
            : 0;

        $mapRisks = RiskScore::with('country')
            ->whereHas('country')
            ->get()
            ->map(function ($risk) {

                if (!$risk->country || !$risk->country->latitude || !$risk->country->longitude) {
                    return null;
                }

                return [
                    'country_name' => $risk->country->country_name,
                    'latitude'     => $risk->country->latitude,
                    'longitude'    => $risk->country->longitude,
                    'risk_level'   => $risk->risk_level,
                    'total_score'  => $risk->total_score,
                ];
            })
            ->filter()
            ->values();

        $latestPorts = Port::with('country')
            ->orderBy('port_name')
            ->take(5)
            ->get();

        $chartSummary = [
            $low,
            $medium,
            $high,
        ];

        return view('dashboard.index', compact(
            'countryCount',
            'weatherCount',
            'currencyCount',
            'newsCount',

            'topRisks',
            'latestWeather',
            'latestNews',
            'latestCurrencies',
            'latestPorts',
            'mapRisks',

            'low',
            'medium',
            'high',

            'chartRisk',
            'chartSummary',

            'averageRisk',
            'highestRisk',
            'lowRiskCount',
            'highRiskCount',
            'totalRisk',
            'riskPercentage'
        ));
    }
}