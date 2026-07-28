<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherLog extends Model
{
    use HasFactory;

    protected $fillable = [
    'country_id',
    'temperature',
    'rainfall',
    'wind_speed',
    'storm_risk',
    'recorded_at'
];
    protected $casts = [
        'recorded_at' => 'datetime',
        'storm_risk' => 'boolean',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}