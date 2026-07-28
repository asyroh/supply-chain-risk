<?php

namespace App\Services;

use App\Models\Country;
use App\Models\WeatherLog;
use App\Models\ExchangeRate;
use App\Models\News;
use App\Models\RiskScore;
use App\Models\EconomicIndicator;

class RiskService
{
    public function sync()
    {
        $countries = Country::all();

        foreach ($countries as $country) {

            $weather = WeatherLog::where('country_id', $country->id)
                ->latest('recorded_at')
                ->first();

            $currency = ExchangeRate::where('country_id', $country->id)
                ->latest('recorded_at')
                ->first();

            $news = News::where('country_id', $country->id)
                ->latest('published_at')
                ->take(10)
                ->get();

            $economic = EconomicIndicator::where('country_id', $country->id)
                ->latest()
                ->first();

            /*
            |--------------------------------------------------------------------------
            | Weather Score (0-25)
            |--------------------------------------------------------------------------
            */

            $weatherScore = 0;

            if ($weather) {

                if ($weather->storm_risk) {
                    $weatherScore += 15;
                }

                if ($weather->rainfall > 100) {
                    $weatherScore += 5;
                }

                if ($weather->wind_speed > 40) {
                    $weatherScore += 5;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Currency Score (0-25)
            |--------------------------------------------------------------------------
            */

            $currencyScore = 0;

            if ($currency) {

                if ($currency->exchange_rate < 0.8) {
                    $currencyScore = 20;
                } elseif ($currency->exchange_rate < 1) {
                    $currencyScore = 10;
                } else {
                    $currencyScore = 5;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Economic Score (0-25)
            |--------------------------------------------------------------------------
            */

            $economicScore = 0;

            if ($economic) {

                if ($economic->inflation > 10) {
                    $economicScore += 15;
                } elseif ($economic->inflation > 5) {
                    $economicScore += 10;
                }

                if ($economic->gdp_growth < 0) {
                    $economicScore += 10;
                } elseif ($economic->gdp_growth < 2) {
                    $economicScore += 5;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | News Score (0-25)
            |--------------------------------------------------------------------------
            */

            $newsScore = 0;

            foreach ($news as $item) {

                $sentiment = strtolower($item->sentiment ?? 'neutral');

                if ($sentiment == 'negative') {
                    $newsScore += 3;
                } elseif ($sentiment == 'neutral') {
                    $newsScore += 1;
                }
            }

            if ($newsScore > 25) {
                $newsScore = 25;
            }

            /*
            |--------------------------------------------------------------------------
            | Total Score
            |--------------------------------------------------------------------------
            */

            $totalScore =
                $weatherScore +
                $currencyScore +
                $economicScore +
                $newsScore;

            if ($totalScore >= 70) {

                $riskLevel = 'High';

                $recommendation = 'Avoid shipment and monitor continuously.';
            } elseif ($totalScore >= 40) {

                $riskLevel = 'Medium';

                $recommendation = 'Proceed with caution and prepare mitigation.';
            } else {

                $riskLevel = 'Low';

                $recommendation = 'Safe for logistics operation.';
            }

            RiskScore::updateOrCreate(
                [
                    'country_id' => $country->id
                ],
                [
                    'weather_score' => $weatherScore,
                    'currency_score' => $currencyScore,
                    'inflation_score' => $economicScore,
                    'news_score' => $newsScore,
                    'total_score' => $totalScore,
                    'risk_level' => $riskLevel,
                    'recommendation' => $recommendation,
                ]
            );
        }

        return 'Risk Score Updated Successfully';
    }
}