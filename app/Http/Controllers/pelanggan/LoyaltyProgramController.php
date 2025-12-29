<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyProgram;
use App\Models\PoinTransaksi;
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
        $program = LoyaltyProgram::orderByDesc('id_program')->get();

        return view('pelanggan.loyalty-program.index', compact('program'));
    }

    /**
     * ===============================
     * PROSES TUKAR POIN
     * ===============================
     */
    public function claim($id)
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        // Ambil reward berdasarkan id_program
        $reward = LoyaltyProgram::where('id_program', $id)->firstOrFail();

        // Cek apakah poin cukup
        if ($pelanggan->total_poin < $reward->syarat_poin) {
            return back()->with('error', 'Poin kamu tidak mencukupi.');
        }

        // Hitung sisa poin
        $sisaPoin = $pelanggan->total_poin - $reward->syarat_poin;

        // Simpan ke tabel poin_transaksi
        PoinTransaksi::create([
            'id_pelanggan'   => $pelanggan->id_pelanggan,
            'jenis'          => 'kurang',
            'sumber'         => 'penukaran',
            'id_sumber'      => $reward->id_program,
            'poin_perubahan' => $reward->syarat_poin,
            'poin_total'     => $sisaPoin,
            'deskripsi'      => 'Penukaran reward: ' . $reward->nama_program,
            'tanggal'        => now()->toDateString(),
            'jam'            => now()->format('H:i:s'),
        ]);

        // Update saldo pelanggan
        $pelanggan->update([
            'total_poin' => $sisaPoin
        ]);

        return redirect()
            ->route('pelanggan.loyalty-program.index')
            ->with('success', '🎉 Reward berhasil ditukarkan!');
    }
}
