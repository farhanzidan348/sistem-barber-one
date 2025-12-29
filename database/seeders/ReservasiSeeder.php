<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('reservasi')->insert([
            [
                'id_pelanggan' => 1,
                'tanggal_reservasi' => now()->toDateString(),
                'jam_reservasi' => '10:00:00',
                'status' => 'selesai',
                'total_harga' => 50000
            ],
            [
                'id_pelanggan' => 2,
                'tanggal_reservasi' => now()->addDay()->toDateString(),
                'jam_reservasi' => '14:00:00',
                'status' => 'menunggu',
                'total_harga' => 30000
            ]
        ]);
    }
}
