<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenukaranPoinLoyaltySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('penukaran_poin_loyalty')->insert([
            [
                'id_pelanggan' => 1,
                'id_program' => 1,
                'tanggal_penukaran' => now()->toDateString(),
                'status' => 'disetujui'
            ],
            [
                'id_pelanggan' => 2,
                'id_program' => 2,
                'tanggal_penukaran' => now()->subDays(2)->toDateString(),
                'status' => 'pending'
            ]
        ]);
    }
}
