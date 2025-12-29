<?php

namespace App\Http\Controllers;

use App\Models\PoinLoyalty;
use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class PoinLoyaltyController extends Controller
{
    /** ===========================================
     *  🧾 1. REKAP TOTAL POIN PER PELANGGAN
     *  =========================================== */
    public function rekap()
    {
        $data = Pelanggan::select('id_pelanggan', 'nama_pelanggan')
            ->withSum('poinLoyalty as total_poin', 'jumlah_poin')
            ->get();

        return view('admin.pelanggan.poin_rekap', compact('data'));
    }

    /** ===========================================
     *  📋 2. DETAIL RIWAYAT POIN TIAP PELANGGAN
     *  =========================================== */
    public function detail($id_pelanggan)
    {
        $pelanggan = Pelanggan::findOrFail($id_pelanggan);

        $data = PoinLoyalty::with(['layanan'])
            ->where('id_pelanggan', $id_pelanggan)
            ->orderByDesc('tanggal')
            ->get();

        return view('admin.pelanggan.poin', compact('pelanggan', 'data'));
    }
    /** 🧾 Riwayat penukaran poin loyalty pelanggan */
public function riwayatPenukaran()
{
    $data = \App\Models\PenukaranPoinLoyalty::with(['pelanggan', 'program'])
        ->orderByDesc('tanggal_penukaran')
        ->get();

    return view('admin.poin.penukaran', compact('data'));
}


    /** ===========================================
     *  ➕ 3. TAMBAH POIN WALK-IN (MANUAL ADMIN)
     *  =========================================== */
    public function addWalkIn(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_layanan'   => 'required|exists:layanan,id_layanan',
        ]);

        $pel = Pelanggan::findOrFail($request->id_pelanggan);
        $layanan = Layanan::findOrFail($request->id_layanan);

        // Cegah duplikasi poin di hari yang sama untuk layanan yang sama
        $sudahAda = PoinLoyalty::where('id_pelanggan', $pel->id_pelanggan)
            ->where('id_layanan', $layanan->id_layanan)
            ->whereDate('tanggal', now()->toDateString())
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Poin untuk layanan ini sudah diberikan hari ini.');
        }

        // Tambah poin
        $poin = $layanan->poin_didapat;

        PoinLoyalty::create([
            'id_pelanggan' => $pel->id_pelanggan,
            'id_layanan'   => $layanan->id_layanan,
            'jumlah_poin'  => $poin,
            'keterangan'   => $layanan->nama_layanan,
            'sumber'       => 'walkin',
            'tanggal'      => now()->toDateString(),
        ]);

        $pel->increment('total_poin', $poin);

        return back()->with('success', "{$poin} poin berhasil ditambahkan untuk {$pel->nama_pelanggan}.");
    }
}
