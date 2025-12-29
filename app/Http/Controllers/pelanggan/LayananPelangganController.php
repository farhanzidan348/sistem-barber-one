<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Layanan;

class LayananPelangganController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderBy('id_layanan', 'ASC')->get();

        return view('pelanggan.layanan.index', compact('layanan'));
    }
}
