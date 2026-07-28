<?php

namespace App\Services;

use App\Models\Country;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\Http;

class CurrencyService
{
    public function sync()
    {
        set_time_limit(0);

        ExchangeRate::truncate();

        $response = Http::withoutVerifying()
            ->timeout(30)
            ->get(
                "https://v6.exchangerate-api.com/v6/" .
                env('EXCHANGE_RATE_API_KEY') .
                "/latest/USD"
            );

        if (!$response->successful()) {
            return "Gagal mengambil data Exchange Rate.";
        }

        $rates = $response->json()['conversion_rates'] ?? [];

        $countries = Country::all();

        foreach ($countries as $country) {

            if (!$country->currency_code) {
                continue;
            }

            $rate = $rates[$country->currency_code] ?? null;

            if (!$rate) {
                continue;
            }

            ExchangeRate::create([
                'country_id'      => $country->id,
                'base_currency'   => 'USD',
                'target_currency' => $country->currency_code,
                'exchange_rate'   => $rate,
                'recorded_at'     => now(),
            ]);
        }

        return redirect('/currency');
    }
}