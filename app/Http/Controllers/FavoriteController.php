<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Favorite;
use App\Models\RiskScore;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = \App\Models\Favorite::with([
            'country.riskScore',
            'country.weatherLogs',
            'country.exchangeRates'
        ])->get();

        return view('favorites.index', compact('favorites'));
    }

    public function store($id)
    {
        Favorite::firstOrCreate([
            'country_id' => $id
        ]);

        return back()->with('success', 'Country added to favorites.');
    }

    public function destroy($id)
    {
        Favorite::where('country_id', $id)->delete();

        return back()->with('success', 'Country removed from favorites.');
    }
}