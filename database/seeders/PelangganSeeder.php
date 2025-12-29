<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pelanggan')->insert([
            [
                'nama_pelanggan' => 'Aden Sahwaludin',
                'email' => 'aden@gmail.com',
                'no_telp' => '081234567890',
                'alamat' => 'Yogyakarta',
                'total_poin' => 10,
            ],
            [
                'nama_pelanggan' => 'Mega Dwi Wahyuni',
                'email' => 'mega@gmail.com',
                'no_telp' => '081234567891',
                'alamat' => 'Sleman',
                'total_poin' => 20,
            ],
        ]);
    }
}
