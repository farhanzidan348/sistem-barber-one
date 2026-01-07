<?php

namespace App\Http\Controllers;

use App\Models\PoinTransaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\LoyaltyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoinTransaksiController extends Controller
{
    /* ============================================================
     * ADMIN — REKAP TOTAL POIN
     * ============================================================ */
    public function rekap()
    {
        $data = Pelanggan::with('poinTransaksi')->get()->map(function ($p) {
            return [
                'id_pelanggan'   => $p->id_pelanggan,
                'nama_pelanggan' => $p->nama_pelanggan,
                'email'          => $p->email,
                'total_poin'     => $p->total_poin,
            ];
        });

        return view('admin.poin.rekap', compact('data'));
    }

    /* ============================================================
     * DETAIL RIWAYAT
     * ============================================================ */
    public function detail($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $poin = PoinTransaksi::where('id_pelanggan', $id)
            ->orderByDesc('id_transaksi')
            ->get();

        return view('admin.poin.detail', compact('pelanggan', 'poin'));
    }

    /* ============================================================
     * WALK-IN
     * ============================================================ */
    public function addWalkIn(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_layanan'   => 'required|exists:layanan,id_layanan',
        ]);

        $pelanggan = Pelanggan::findOrFail($request->id_pelanggan);
        $layanan   = Layanan::findOrFail($request->id_layanan);

        if ($layanan->poin_didapat <= 0) {
            return back()->with('error', 'Layanan ini tidak memiliki poin.');
        }

        $saldoBaru = $pelanggan->total_poin + $layanan->poin_didapat;

        PoinTransaksi::create([
            'id_pelanggan'   => $pelanggan->id_pelanggan,
            'jenis'          => 'tambah',
            'sumber'         => 'walkin',
            'id_sumber'      => $layanan->id_layanan,
            'poin_perubahan' => $layanan->poin_didapat,
            'poin_total'     => $saldoBaru,
            'deskripsi'      => 'Poin walk-in: ' . $layanan->nama_layanan,
            'tanggal'        => now()->toDateString(),
            'jam'            => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Poin berhasil ditambahkan.');
    }

    /* ============================================================
     * PENUKARAN POIN
     * ============================================================ */
    public function tukarPoin(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_program'   => 'required|exists:loyalty_program,id_program',
        ]);

        $pelanggan = Pelanggan::findOrFail($request->id_pelanggan);
        $program   = LoyaltyProgram::findOrFail($request->id_program);

        if ($pelanggan->total_poin < $program->syarat_poin) {
            return back()->with('error', 'Poin kamu tidak mencukupi.');
        }

        $saldoBaru = $pelanggan->total_poin - $program->syarat_poin;

        $transaksi = PoinTransaksi::create([
            'id_pelanggan'   => $pelanggan->id_pelanggan,
            'jenis'          => 'kurang',
            'sumber'         => 'penukaran',
            'id_sumber'      => $program->id_program,
            'poin_perubahan' => $program->syarat_poin,
            'poin_total'     => $saldoBaru,
            'deskripsi'      => 'Penukaran reward: ' . $program->nama_program,
            'tanggal'        => now()->toDateString(),
            'jam'            => now()->format('H:i:s'),
        ]);

        return redirect()
            ->route('pelanggan.loyalty-program.result', $transaksi->id_transaksi);
    }

    /* ============================================================
     * RIWAYAT PELANGGAN
     * ============================================================ */
    public function riwayatPelanggan()
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $riwayat = PoinTransaksi::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id_transaksi')
            ->get();

        return view('pelanggan.poin.index', compact('pelanggan', 'riwayat'));
    }

public function tandaiDigunakan($id)
{
    $trx = \App\Models\PoinTransaksi::where('id_transaksi', $id)
        ->where('sumber', 'penukaran')
        ->where('status_penggunaan', 'belum')
        ->firstOrFail();

    $trx->update([
        'status_penggunaan' => 'digunakan'
    ]);

    return back()->with('success', 'Reward berhasil digunakan');
}
}
