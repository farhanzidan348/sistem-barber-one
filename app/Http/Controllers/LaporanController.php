<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PoinTransaksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /* ============================================================
     * LAPORAN POIN LOYALTY — FINAL VERSION (PRODUCTION READY)
     * ------------------------------------------------------------
     * ✔ Satu halaman
     * ✔ Filter global (tanggal / bulan / tahun / sumber / pelanggan)
     * ✔ Ringkas per pelanggan (MASTER)
     * ✔ Detail progressive disclosure
     *    - Poin Masuk  : Reservasi + Walk-in
     *    - Poin Keluar : Penukaran (pakai nama program)
     * ✔ Sinkron dengan UI modern
     * ============================================================
     */
    public function loyaltyIndex(Request $r)
    {
        /* ========================================================
         * FILTER INPUT
         * ======================================================== */
        $tanggal   = $r->query('tanggal');    // yyyy-mm-dd
        $bulan     = $r->query('bulan');      // 1–12
        $tahun     = $r->query('tahun');      // yyyy
        $sumber    = $r->query('sumber');     // reservasi | walkin | penukaran
        $pelanggan = trim((string) $r->query('pelanggan', ''));

        /* ========================================================
         * DEFAULT PERIODE (AMAN & MASUK AKAL)
         * ======================================================== */
        if (!$tanggal && !$bulan && !$tahun) {
            $bulan = now()->month;
            $tahun = now()->year;
        }

        /* ========================================================
         * BASE QUERY (SINGLE SOURCE OF TRUTH)
         * ======================================================== */
        $baseQuery = PoinTransaksi::with([
            'pelanggan',
            'program', // hanya terpakai saat penukaran
        ]);

        if ($tanggal) {
            $baseQuery->whereDate('tanggal', $tanggal);
        }

        if ($bulan) {
            $baseQuery->whereMonth('tanggal', $bulan);
        }

        if ($tahun) {
            $baseQuery->whereYear('tanggal', $tahun);
        }

        if ($sumber) {
            $baseQuery->where('sumber', $sumber);
        }

        if ($pelanggan !== '') {
            $baseQuery->whereHas('pelanggan', function ($q) use ($pelanggan) {
                $q->where('nama_pelanggan', 'like', "%{$pelanggan}%");
            });
        }

        /* ========================================================
         * LEVEL 1 — MASTER (RINGKAS PER PELANGGAN)
         * ======================================================== */
        $ringkas = (clone $baseQuery)
    ->select(
        'id_pelanggan',
        DB::raw("
            SUM(
                CASE
                    WHEN jenis = 'tambah' THEN poin_perubahan
                    WHEN jenis = 'kurang' THEN -poin_perubahan
                    ELSE 0
                END
            ) as total_poin
        ")
    )
    ->groupBy('id_pelanggan')
    ->orderByDesc('total_poin')
    ->get()
    ->map(function ($row) {
        return [
            'id_pelanggan' => $row->id_pelanggan,
            'nama'         => $row->pelanggan->nama_pelanggan ?? '-',
            'total_poin'   => (int) $row->total_poin,
        ];
    })
    ->toArray();


        /* ========================================================
         * LEVEL 2 — DETAIL POIN MASUK
         * (RESERVASI + WALK-IN)
         * ======================================================== */
        $detailMasuk = (clone $baseQuery)
            ->where('jenis', 'tambah')
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get()
            ->groupBy('id_pelanggan')
            ->map(function ($rows) {
                return $rows->map(function ($p) {
                    return [
                        'sumber'   => ucfirst($p->sumber), // Reservasi / Walkin
                        'poin'     => (int) $p->poin_perubahan,
                        'tanggal'  => Carbon::parse($p->tanggal)->format('d/m/Y'),
                        'jam'      => $p->jam ? substr($p->jam, 0, 5) : '-',
                    ];
                })->toArray();
            })
            ->toArray();

        /* ========================================================
         * LEVEL 3 — DETAIL POIN KELUAR
         * (PENUKARAN PROGRAM LOYALTY)
         * ======================================================== */
     $detailKeluar = (clone $baseQuery)
    ->where('jenis', 'kurang')
    ->where('sumber', 'penukaran')
    ->orderBy('tanggal')
    ->orderBy('jam')
    ->get()
    ->groupBy('id_pelanggan')
    ->map(function ($rows) {
        return $rows->map(function ($p) {
            return [
                'id_transaksi'     => $p->id_transaksi,
                'program'          => $p->program->nama_program ?? '-',
                'poin'             => abs((int) $p->poin_perubahan),
                'tanggal'          => \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y'),
                'jam'              => $p->jam ? substr($p->jam, 0, 5) : '-',
                'status_penggunaan'=> $p->status_penggunaan ?? 'belum',
            ];
        })->toArray();
    })
    ->toArray();


        /* ========================================================
         * RETURN VIEW
         * ======================================================== */
        return view('admin.laporan.loyalty', compact(
            'ringkas',
            'detailMasuk',
            'detailKeluar',
            'tanggal',
            'bulan',
            'tahun',
            'sumber',
            'pelanggan'
        ));
    }
}
