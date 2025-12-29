<?php

namespace App\Http\Controllers;

use App\Models\PoinTransaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\LoyaltyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PoinTransaksiController extends Controller
{
    /* ============================================================
     * ADMIN — REKAP TOTAL POIN SEMUA PELANGGAN
     * ============================================================ */
    public function rekap()
    {
        $data = Pelanggan::withSum('poinTransaksi as total_poin', 'poin_perubahan')
            ->orderByDesc('total_poin')
            ->get();

        return view('admin.poin.rekap', compact('data'));
    }

    /* ============================================================
     * ADMIN — DETAIL RIWAYAT PELANGGAN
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
     * ADMIN — RIWAYAT PENUKARAN
     * ============================================================ */
    public function riwayatPenukaran()
    {
        $data = PoinTransaksi::with('pelanggan')
            ->where('jenis', 'kurang')
            ->where('sumber', 'penukaran')
            ->orderByDesc('id_transaksi')
            ->get();

        return view('admin.poin.penukaran', compact('data'));
    }

    /* ============================================================
     * ADMIN — TAMBAH POIN (WALK-IN)
     * ============================================================ */
    public function addWalkIn(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_layanan'   => 'required|exists:layanan,id_layanan',
        ]);

        $pelanggan = Pelanggan::findOrFail($request->id_pelanggan);
        $layanan   = Layanan::findOrFail($request->id_layanan);

        $poin = (int) $layanan->poin_didapat;

        if ($poin <= 0) {
            return back()->with('error', 'Layanan ini tidak memiliki poin.');
        }

        $today = Carbon::today()->toDateString();

        // Cegah double input hari yang sama
        $exists = PoinTransaksi::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->where('jenis', 'tambah')
            ->where('sumber', 'walkin')
            ->where('id_sumber', $layanan->id_layanan)
            ->whereDate('tanggal', $today)
            ->exists();

        if ($exists) {
            return back()->with('warning', 'Poin hari ini sudah ditambahkan.');
        }

        $saldoTerakhir = PoinTransaksi::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->sum('poin_perubahan');

        $saldoBaru = $saldoTerakhir + $poin;

        PoinTransaksi::create([
            'id_pelanggan'   => $pelanggan->id_pelanggan,
            'jenis'          => 'tambah',
            'sumber'         => 'walkin',
            'id_sumber'      => $layanan->id_layanan,
            'poin_perubahan' => $poin,
            'poin_total'     => $saldoBaru,
            'deskripsi'      => 'Poin walk-in: ' . $layanan->nama_layanan,
            'tanggal'        => $today,
            'jam'            => Carbon::now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Poin berhasil ditambahkan.');
    }

    /* ============================================================
     * ADMIN / PELANGGAN — PENUKARAN POIN
     * ============================================================ */
    public function tukarPoin(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_program'   => 'required|exists:loyalty_program,id_program',
        ]);

        $pelanggan = Pelanggan::findOrFail($request->id_pelanggan);
        $program   = LoyaltyProgram::findOrFail($request->id_program);

        $saldoSaatIni = PoinTransaksi::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->sum('poin_perubahan');

        if ($saldoSaatIni < $program->syarat_poin) {
            return back()->with('error', 'Poin pelanggan tidak mencukupi.');
        }

        $saldoBaru = $saldoSaatIni - $program->syarat_poin;

        PoinTransaksi::create([
            'id_pelanggan'   => $pelanggan->id_pelanggan,
            'jenis'          => 'kurang',
            'sumber'         => 'penukaran',
            'id_sumber'      => $program->id_program,
            'poin_perubahan' => $program->syarat_poin,
            'poin_total'     => $saldoBaru,
            'deskripsi'      => 'Penukaran reward: ' . $program->nama_program,
            'tanggal'        => Carbon::today()->toDateString(),
            'jam'            => Carbon::now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Penukaran poin berhasil.');
    }

    /* ============================================================
     * PELANGGAN — RIWAYAT SENDIRI
     * ============================================================ */
    public function riwayatPelanggan()
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $riwayat = PoinTransaksi::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id_transaksi')
            ->get();

        return view('pelanggan.poin.index', compact('pelanggan', 'riwayat'));
    }
}
