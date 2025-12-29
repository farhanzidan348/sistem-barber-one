<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoyaltyProgramSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('loyalty_program')->insert([
            [
                'nama_program' => 'Free Haircut',
                'deskripsi' => 'Gratis potong rambut dengan 50 poin',
                'syarat_poin' => 50,
                'reward' => 'Potong gratis'
            ],
            [
                'nama_program' => 'Discount 20%',
                'deskripsi' => 'Dapat diskon 20% untuk 30 poin',
                'syarat_poin' => 30,
                'reward' => 'Diskon 20%'
            ]
        ]);
    }
}
