<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'weather_score',
        'inflation_score',
        'currency_score',
        'news_score',
        'total_score',
        'risk_level',
        'recommendation',
    ];

    protected $casts = [
        'weather_score' => 'float',
        'inflation_score' => 'float',
        'currency_score' => 'float',
        'news_score' => 'float',
        'total_score' => 'float',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}