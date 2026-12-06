<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin CargoTrace',
                'email' => 'admin@cargotrace.test',
                'password' => Hash::make('CargoTrace2026!'),
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Operator Logistik',
                'email' => 'operator@cargotrace.test',
                'password' => Hash::make('CargoTrace2026!'),
                'role' => User::ROLE_OPERATOR,
            ],
            [
                'name' => 'Salis Safira Ramadhona',
                'email' => 'salis.customer@cargotrace.test',
                'password' => Hash::make('CargoTrace2026!'),
                'role' => User::ROLE_CUSTOMER,
            ],
            [
                'name' => 'PT Samudra Nusantara',
                'email' => 'client2@cargotrace.test',
                'password' => Hash::make('CargoTrace2026!'),
                'role' => User::ROLE_CUSTOMER,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
