<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================
        // 🔐 ADMIN DEFAULT (akun login utama)
        // =====================================
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Barber',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        Admin::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama_admin' => 'Admin Barber',
                'password' => Hash::make('admin123'),
            ]
        );

    }
}
