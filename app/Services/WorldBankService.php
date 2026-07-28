<?php

namespace App\Services;

use App\Models\Country;
use Illuminate\Support\Facades\Http;

class WorldBankService
{
    public function sync()
    {
        set_time_limit(0);

        $countries = Country::whereIn('country_code', [
            'ID',
            'US',
            'CN',
            'JP',
            'SG',
            'MY',
            'TH',
            'VN',
            'KR',
            'AU',
        ])->get();

        foreach ($countries as $country) {

            $code = strtolower($country->country_code);

            try {

                $country->update([
                    'gdp' => $this->getIndicator($code, 'NY.GDP.MKTP.CD'),
                    'inflation' => $this->getIndicator($code, 'FP.CPI.TOTL.ZG'),
                    'exports' => $this->getIndicator($code, 'NE.EXP.GNFS.CD'),
                    'imports' => $this->getIndicator($code, 'NE.IMP.GNFS.CD'),
                ]);

            } catch (\Throwable $e) {
                continue;
            }

            usleep(100000);
        }

        return redirect('/countries');
    }

    private function getIndicator($countryCode, $indicator)
    {
        $url = "https://api.worldbank.org/v2/country/{$countryCode}/indicator/{$indicator}?format=json&per_page=100";

        $response = Http::withoutVerifying()
            ->timeout(10)
            ->get($url);

        if (!$response->successful()) {
            return null;
        }

        $json = $response->json();

        if (!isset($json[1])) {
            return null;
        }

        foreach ($json[1] as $row) {
            if ($row['value'] !== null) {
                return $row['value'];
            }
        }

        return null;
    }
}