<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'    => 'Admin Techcare',
                'email'   => 'admin@techcare.test',
                'role'    => User::ROLE_ADMIN,
                'phone'   => '081200000001',
                'address' => 'Batam Center, Batam',
            ],
            [
                'name'    => 'Teknisi Techcare',
                'email'   => 'teknisi@techcare.test',
                'role'    => User::ROLE_TEKNISI,
                'phone'   => '081200000002',
                'address' => 'Nagoya, Batam',
            ],
            [
                'name'    => 'Customer Demo',
                'email'   => 'customer@techcare.test',
                'role'    => User::ROLE_CUSTOMER,
                'phone'   => '081200000003',
                'address' => 'Sei Panas, Batam',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data + ['password' => 'password123']
            );
        }
    }
}
