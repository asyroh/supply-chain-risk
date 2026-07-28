<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Port;
use Illuminate\Database\Seeder;

class PortSeeder extends Seeder
{
    public function run(): void
    {
        $ports = require database_path('data/ports.php');

        foreach ($ports as $item) {

            $country = Country::where('country_name', $item['country'])->first();

            if (!$country) {
                continue;
            }

            Port::updateOrCreate(
                [
                    'port_code' => $item['port_code']
                ],
                [
                    'country_id' => $country->id,
                    'port_name' => $item['port_name'],
                    'city' => $item['city'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'status' => 'Active',
                ]
            );
        }
    }
}