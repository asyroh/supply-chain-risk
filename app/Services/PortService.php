<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Port;

class PortService
{
    public function sync(): string
    {
        Port::truncate();

        $ports = [

            // Indonesia
            ['ID','Tanjung Priok','Jakarta','IDTPP',-6.1048,106.8860,'Active'],
            ['ID','Tanjung Perak','Surabaya','IDSUB',-7.2048,112.7348,'Active'],

            // Singapore
            ['SG','Port of Singapore','Singapore','SGSIN',1.2644,103.8405,'Busy'],

            // China
            ['CN','Port of Shanghai','Shanghai','CNSHA',31.2304,121.4737,'Busy'],
            ['CN','Port of Shenzhen','Shenzhen','CNSZX',22.5431,114.0579,'Busy'],

            // Japan
            ['JP','Port of Tokyo','Tokyo','JPTYO',35.6575,139.7976,'Active'],
            ['JP','Port of Yokohama','Yokohama','JPYOK',35.4437,139.6380,'Active'],

            // South Korea
            ['KR','Port of Busan','Busan','KRPUS',35.1047,129.0403,'Busy'],

            // Malaysia
            ['MY','Port Klang','Selangor','MYPKG',3.0019,101.3928,'Active'],

            // Thailand
            ['TH','Laem Chabang','Chonburi','THLCH',13.0827,100.8830,'Active'],

            // Vietnam
            ['VN','Hai Phong Port','Hai Phong','VNHPH',20.8449,106.6881,'Active'],

            // India
            ['IN','Jawaharlal Nehru Port','Mumbai','INNSA',18.9498,72.9483,'Busy'],

            // United States
            ['US','Port of Los Angeles','California','USLAX',33.7405,-118.2719,'Busy'],
            ['US','Port of New York','New York','USNYC',40.6840,-74.0062,'Active'],

            // Netherlands
            ['NL','Port of Rotterdam','Rotterdam','NLRTM',51.9244,4.4777,'Busy'],

            // Germany
            ['DE','Port of Hamburg','Hamburg','DEHAM',53.5511,9.9937,'Active'],

            // UAE
            ['AE','Jebel Ali Port','Dubai','AEJEA',25.0112,55.0612,'Busy'],

            // Australia
            ['AU','Port of Melbourne','Melbourne','AUMEL',-37.8140,144.9633,'Active'],

        ];

        $count = 0;

        foreach ($ports as $port) {

            $country = Country::where('country_code', $port[0])->first();

            if (!$country) {
                continue;
            }

            Port::create([
                'country_id' => $country->id,
                'port_name'  => $port[1],
                'city'       => $port[2],
                'port_code'  => $port[3],
                'latitude'   => $port[4],
                'longitude'  => $port[5],
                'status'     => $port[6],
            ]);

            $count++;
        }

        return "{$count} ports synchronized successfully.";
    }
}