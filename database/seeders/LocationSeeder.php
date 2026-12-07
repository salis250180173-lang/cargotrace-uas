<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            // Maritime Ports
            [
                'name' => 'Belawan Medan',
                'country' => 'Indonesia',
                'location_code' => 'IDBLW',
                'latitude' => 3.7889000,
                'longitude' => 98.6881000,
            ],
            [
                'name' => 'Tanjung Priok Jakarta',
                'country' => 'Indonesia',
                'location_code' => 'IDJKT',
                'latitude' => -6.1017270,
                'longitude' => 106.8687360,
            ],
            [
                'name' => 'Tanjung Perak Surabaya',
                'country' => 'Indonesia',
                'location_code' => 'IDSUB',
                'latitude' => -7.1997000,
                'longitude' => 112.7347000,
            ],
            [
                'name' => 'Makassar',
                'country' => 'Indonesia',
                'location_code' => 'IDMAK',
                'latitude' => -5.1154000,
                'longitude' => 119.4063000,
            ],
            [
                'name' => 'Port of Singapore',
                'country' => 'Singapore',
                'location_code' => 'SGSIN',
                'latitude' => 1.2644630,
                'longitude' => 103.8222090,
            ],
            [
                'name' => 'Port Klang Malaysia',
                'country' => 'Malaysia',
                'location_code' => 'MYPKG',
                'latitude' => 3.0000000,
                'longitude' => 101.4000000,
            ],
            // Inland / Land Logistics Hubs
            [
                'name' => 'Medan Inland Depot',
                'country' => 'Indonesia',
                'location_code' => 'IDMDN',
                'latitude' => 3.5952000,
                'longitude' => 98.6722000,
            ],
            [
                'name' => 'Cikarang Dry Port',
                'country' => 'Indonesia',
                'location_code' => 'IDCKR',
                'latitude' => -6.2836000,
                'longitude' => 107.1492000,
            ],
            [
                'name' => 'Bandung Logistics Hub',
                'country' => 'Indonesia',
                'location_code' => 'IDBDO',
                'latitude' => -6.9175000,
                'longitude' => 107.6191000,
            ],
            [
                'name' => 'Surabaya Inland Terminal',
                'country' => 'Indonesia',
                'location_code' => 'IDSBY',
                'latitude' => -7.2575000,
                'longitude' => 112.7521000,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['location_code' => $location['location_code']],
                $location
            );
        }
    }
}
