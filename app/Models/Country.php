<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Favorite;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_code',
        'country_name',
        'official_name',
        'capital',
        'region',
        'subregion',
        'currency_code',
        'currency_name',
        'flag',
        'population',

        'gdp',
        'inflation',
        'exports',
        'imports',

        'latitude',
        'longitude',
    ];

    public function ports()
    {
        return $this->hasMany(Port::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function weatherLogs()
    {
        return $this->hasMany(WeatherLog::class);
    }

    public function exchangeRates()
    {
        return $this->hasMany(ExchangeRate::class);
    }

    public function riskScore()
    {
        return $this->hasOne(RiskScore::class);
    }
}