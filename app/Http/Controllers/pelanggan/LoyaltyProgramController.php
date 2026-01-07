<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyProgram;
use App\Models\PoinTransaksi;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;

class LoyaltyProgramController extends Controller
{
    /**
     * ===============================
     * HALAMAN PROGRAM LOYALTY
     * ===============================
     */
    public function index()
    {
        $pelanggan = Pelanggan::with('poinTransaksi')
            ->findOrFail(Auth::guard('pelanggan')->id());

        $program = LoyaltyProgram::orderByDesc('id_program')->get();

        return view('pelanggan.loyalty-program.index', compact('pelanggan', 'program'));
    }

  
   public function claim($id)
{
    $pelanggan = Pelanggan::findOrFail(Auth::guard('pelanggan')->id());
    $reward = LoyaltyProgram::findOrFail($id);

    // Ambil total poin real-time
    $totalPoin = $pelanggan->total_poin;

    if ($totalPoin < $reward->syarat_poin) {
        return back()->with('error', 'Poin kamu tidak mencukupi.');
    }

    // SIMPAN TRANSAKSI
    $transaksi = PoinTransaksi::create([
        'id_pelanggan'   => $pelanggan->id_pelanggan,
        'jenis'          => 'kurang',
        'sumber'         => 'penukaran',
        'id_sumber'      => $reward->id_program,
        'poin_perubahan' => $reward->syarat_poin,
        'deskripsi'      => 'Penukaran reward: ' . $reward->nama_program,
        'tanggal'        => now()->toDateString(),
        'jam'            => now()->format('H:i:s'),
    ]);

    return redirect()
        ->route('pelanggan.loyalty-program.result', $transaksi->id_transaksi)
        ->with('success', '🎉 Reward berhasil ditukarkan!');
}



    
    public function showResult($id)
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $transaksi = PoinTransaksi::where('id_transaksi', $id)
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->firstOrFail();

        return view('pelanggan.loyalty-program.result', compact('pelanggan', 'transaksi'));
    }
    public function riwayat()
{
    $pelanggan = Auth::guard('pelanggan')->user();

    $riwayat = PoinTransaksi::with('program')
        ->where('id_pelanggan', $pelanggan->id_pelanggan)
        ->where('jenis', 'kurang')
        ->where('sumber', 'penukaran')
        ->orderByDesc('tanggal')
        ->orderByDesc('jam')
        ->get();

    return view('pelanggan.loyalty-program.riwayat', compact(
        'pelanggan',
        'riwayat'
    ));
}

}
