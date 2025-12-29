<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('layanan')->insert([
            [
                'nama_layanan' => 'Haircut Classic',
                'deskripsi' => 'Potong rambut gaya klasik pria',
                'harga' => 30000,
                'poin_didapat' => 5
            ],
            [
                'nama_layanan' => 'Hairwash Premium',
                'deskripsi' => 'Cuci rambut + pijat kepala',
                'harga' => 20000,
                'poin_didapat' => 3
            ],
            [
                'nama_layanan' => 'Coloring',
                'deskripsi' => 'Pewarnaan rambut full head',
                'harga' => 75000,
                'poin_didapat' => 10
            ]
        ]);
    }
}
