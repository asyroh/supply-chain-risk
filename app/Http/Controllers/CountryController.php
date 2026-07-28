<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\WeatherLog;
use App\Models\ExchangeRate;
use App\Models\RiskScore;
use App\Models\News;
use App\Models\Port;
use App\Services\WorldBankService;
use Illuminate\Support\Facades\Storage;
class CountryController extends Controller
{
   public function sync(WorldBankService $worldBank)
{
    $json = file_get_contents(storage_path('app/countries.json'));

    $countries = json_decode($json, true);

    foreach ($countries as $country) {

        $currencyCode = null;
        $currencyName = null;

        if (!empty($country['currencies']) && is_array($country['currencies'])) {
            $currencyCode = array_key_first($country['currencies']);
            $currencyName = $country['currencies'][$currencyCode]['name'] ?? null;
        }

        Country::updateOrCreate(
            [
                'country_code' => $country['cca2'] ?? '',
            ],
            [
                'country_name' => $country['name']['common'] ?? '',
                'official_name' => $country['name']['official'] ?? null,
                'capital' => $country['capital'][0] ?? null,
                'region' => $country['region'] ?? null,
                'subregion' => $country['subregion'] ?? null,
                'currency_code' => $currencyCode,
                'currency_name' => $currencyName,
                'flag' => $country['flags']['png'] ?? null,
                'population' => $country['population'] ?? 0,
                'latitude' => $country['latlng'][0] ?? null,
                'longitude' => $country['latlng'][1] ?? null,
            ]
        );
    }

    return "Import berhasil!";
}
    public function index()
{
    $countries = Country::orderBy('country_name')->paginate(10);

    return view('countries.index', compact('countries'));
}
    public function show(Country $country)
    {
        $country->load([
            'weatherLogs',
            'exchangeRates',
            'riskScore',
            'ports',
        ]);

        $latestWeather = $country->weatherLogs()->latest('recorded_at')->first();

        $latestCurrency = $country->exchangeRates()->latest('recorded_at')->first();

        $risk = $country->riskScore;

        $latestNews = News::where('country_id', $country->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        $ports = $country->ports;

        return view('countries.show', compact(
            'country',
            'latestWeather',
            'latestCurrency',
            'risk',
            'latestNews',
            'ports'
        ));
}
}