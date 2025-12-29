<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetailReservasiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('detail_reservasi')->insert([
            [
                'id_reservasi' => 1,
                'id_layanan' => 1,
                'harga' => 30000
            ],
            [
                'id_reservasi' => 1,
                'id_layanan' => 2,
                'harga' => 20000
            ],
            [
                'id_reservasi' => 2,
                'id_layanan' => 1,
                'harga' => 30000
            ]
        ]);
    }
}
