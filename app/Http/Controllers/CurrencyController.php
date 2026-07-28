<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRate;
use App\Services\CurrencyService;

class CurrencyController extends Controller
{
    public function index()
    {
        $exchangeRates = ExchangeRate::with('country')
            ->latest('recorded_at')
            ->paginate(10);

        return view('currency.index', compact('exchangeRates'));
    }

    public function sync(CurrencyService $service)
    {
        return $service->sync();
    }
}