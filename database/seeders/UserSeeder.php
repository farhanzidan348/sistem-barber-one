<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin Barbershop',
                'email' => 'admin@barbershop.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Aden Sahwaludin',
                'email' => 'aden@gmail.com',
                'password' => Hash::make('pelanggan123'),
                'role' => 'pelanggan',
            ],
            [
                'name' => 'Mega Dwi Wahyuni',
                'email' => 'mega@gmail.com',
                'password' => Hash::make('pelanggan123'),
                'role' => 'pelanggan',
            ],
        ]);
    }
}
