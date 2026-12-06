<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            [
                'name' => 'Meratus Line',
                'code' => 'MRT',
                'contact_email' => 'ops@meratusline.com',
                'contact_phone' => '+62-31-329-1888',
                'is_active' => true,
            ],
            [
                'name' => 'Samudera Indonesia',
                'code' => 'SMI',
                'contact_email' => 'support@samudera.id',
                'contact_phone' => '+62-21-2567-6999',
                'is_active' => true,
            ],
            [
                'name' => 'Maersk Line',
                'code' => 'MSK',
                'contact_email' => 'dispatch@maersk.com',
                'contact_phone' => '+65-6323-8323',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(
                ['code' => $carrier['code']],
                $carrier
            );
        }
    }
}
