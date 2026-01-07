<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\PoinTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /* ===================== INDEX ===================== */
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $chart = $this->chartReservasiPerJam($today);

        return view('admin.dashboard', [
            'today' => $today,
            'kpiReservasiHariIni' => array_sum($chart['values']),
            'kpiWalkinHariIni'    => $this->countWalkin($today),
            'kpiPenukaranHariIni' => $this->countPenukaran($today),
        ]);
    }

    /* ===================== FILTER AJAX ===================== */
    public function filterHari(Request $request)
    {
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();
        $type    = $request->type ?? 'reservasi';

        if ($type === 'walkin') {
            $chart = $this->chartWalkinPerLayanan($tanggal);
            $rows  = $this->tabelWalkin($tanggal);
        } elseif ($type === 'penukaran') {
            $chart = $this->chartPenukaranPerReward($tanggal);
            $rows  = $this->tabelPenukaran($tanggal);
        } else {
            $chart = $this->chartReservasiPerJam($tanggal);
            $rows  = $this->tabelReservasi($tanggal);
        }

        return response()->json([
            'title'  => Carbon::parse($tanggal)->translatedFormat('d F Y'),
            'labels' => $chart['labels'],
            'values' => $chart['values'],
            'rows'   => $rows,
            'chart_type' => $type,
            'kpi' => [
                'reservasi' => array_sum($this->chartReservasiPerJam($tanggal)['values']),
                'walkin'    => $this->countWalkin($tanggal),
                'penukaran' => $this->countPenukaran($tanggal),
            ],
            'top_layanan' => [
                'labels' => $this->getLayananTerlaris($tanggal)->pluck('nama_layanan'),
                'values' => $this->getLayananTerlaris($tanggal)->pluck('total'),
            ],
            'top_pelanggan' => $this->getTopPelanggan($tanggal),
        ]);
    }

    /* ===================== UTIL ===================== */
    private function jamOperasional()
    {
        return collect(range(10, 23))
            ->map(fn ($jam) => sprintf('%02d:00', $jam));
    }

    private function buildChart($rows)
    {
        $jamOperasional = $this->jamOperasional();
        $map = $rows->pluck('total', 'jam');

        return [
            'labels' => $jamOperasional->toArray(),
            'values' => $jamOperasional->map(fn ($jam) => $map[$jam] ?? 0)->toArray(),
        ];
    }

    /* ===================== CHART ===================== */
    private function chartReservasiPerJam($tanggal)
    {
        $rows = Reservasi::select(
                DB::raw("DATE_FORMAT(jam_reservasi, '%H:00') as jam"),
                DB::raw('COUNT(*) as total')
            )
            ->whereDate('tanggal_reservasi', $tanggal)
            ->groupBy('jam')
            ->orderBy('jam')
            ->get();

        return $this->buildChart($rows);
    }

    private function chartWalkinPerLayanan($tanggal)
    {
        $rows = PoinTransaksi::where('jenis', 'tambah')
            ->where('sumber', 'walkin')
            ->whereDate('tanggal', $tanggal)
            ->join('layanan', 'layanan.id_layanan', '=', 'poin_transaksi.id_sumber')
            ->groupBy('layanan.nama_layanan')
            ->select('layanan.nama_layanan as label', DB::raw('COUNT(*) as total'))
            ->get();

        return [
            'labels' => $rows->pluck('label')->toArray(),
            'values' => $rows->pluck('total')->toArray(),
        ];
    }

    private function chartPenukaranPerReward($tanggal)
    {
        $rows = PoinTransaksi::where('jenis', 'kurang')
            ->where('sumber', 'penukaran')
            ->whereDate('tanggal', $tanggal)
            ->join('loyalty_program', 'loyalty_program.id_program', '=', 'poin_transaksi.id_sumber')
            ->groupBy('loyalty_program.nama_program')
            ->select('loyalty_program.nama_program as label', DB::raw('COUNT(*) as total'))
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $rows->pluck('label')->toArray(),
            'values' => $rows->pluck('total')->toArray(),
        ];
    }

    /* ===================== TABLE ===================== */
   private function tabelReservasi($tanggal)
{
    return Reservasi::with(['pelanggan', 'detail.layanan'])
        ->whereDate('tanggal_reservasi', $tanggal)
        ->whereIn('status', ['menunggu', 'hadir', 'selesai'])
        ->orderBy('jam_reservasi')
        ->get()
        ->map(function ($r) {

            $aksi = '-';

            // =====================
            // STATUS: MENUNGGU → HADIR
            // =====================
            if ($r->status === 'menunggu') {
                $aksi = '
                    <form method="POST" action="'.route('admin.reservasi.status', $r->id_reservasi).'" 
                          onsubmit="return confirm(\'Tandai pelanggan sudah hadir?\')">
                        '.csrf_field().'
                        '.method_field('PATCH').'
                        <input type="hidden" name="status" value="hadir">
                        <button class="btn btn-sm btn-warning">
                            Hadir
                        </button>
                    </form>';
            }

            // =====================
            // STATUS: HADIR → SELESAI
            // =====================
            elseif ($r->status === 'hadir') {
                $aksi = '
                    <form method="POST" action="'.route('admin.reservasi.status', $r->id_reservasi).'" 
                          onsubmit="return confirm(\'Yakin ingin menyelesaikan transaksi ini?\')">
                        '.csrf_field().'
                        '.method_field('PATCH').'
                        <input type="hidden" name="status" value="selesai">
                        <button class="btn btn-sm btn-success">
                            Selesai
                        </button>
                    </form>';
            }

            // =====================
            // STATUS: SELESAI → TIDAK BISA APA-APA
            // =====================
            else {
                $aksi = '<span class="text-muted">-</span>';
            }

            return [
                'id_reservasi' => $r->id_reservasi,
                'pelanggan'    => $r->pelanggan->nama_pelanggan ?? '-',
                'layanan'      => $r->detail
                    ->pluck('layanan.nama_layanan')
                    ->filter()
                    ->join(', '),
                'waktu'        => substr($r->jam_reservasi, 0, 5),
                'total'        => number_format($r->total_harga, 0, ',', '.'),
                'status'       => $r->status,
                'aksi'         => $aksi,
            ];
        })
        ->toArray();
}


    private function tabelWalkin($tanggal)
    {
        return PoinTransaksi::where('jenis', 'tambah')
            ->where('sumber', 'walkin')
            ->whereDate('tanggal', $tanggal)
            ->join('layanan', 'layanan.id_layanan', '=', 'poin_transaksi.id_sumber')
            ->with('pelanggan')
            ->select('poin_transaksi.*', 'layanan.nama_layanan')
            ->orderBy('poin_transaksi.id_transaksi')
            ->get()
            ->map(fn ($p) => [
                'pelanggan' => $p->pelanggan->nama_pelanggan ?? '-',
                'layanan'   => $p->nama_layanan,
                'waktu'     => substr($p->jam, 0, 5),
                'total'     => $p->poin_perubahan . ' poin',
                'status'    => 'Walk-in',
            ])
            ->toArray();
    }

    private function tabelPenukaran($tanggal)
    {
        return PoinTransaksi::where('jenis', 'kurang')
            ->where('sumber', 'penukaran')
            ->whereDate('tanggal', $tanggal)
            ->join('loyalty_program', 'loyalty_program.id_program', '=', 'poin_transaksi.id_sumber')
            ->with('pelanggan')
            ->select('poin_transaksi.*', 'loyalty_program.nama_program')
            ->orderBy('poin_transaksi.jam')
            ->get()
            ->map(fn ($p) => [
                'pelanggan' => $p->pelanggan->nama_pelanggan ?? '-',
                'layanan'   => $p->nama_program,
                'waktu'     => $p->jam ? substr($p->jam, 0, 5) : '-',
                'total'     => abs($p->poin_perubahan) . ' poin',
                'status'    => 'Ditukar',
            ])
            ->toArray();
    }

    /* ===================== KPI ===================== */
    private function countWalkin($tanggal)
    {
        return PoinTransaksi::where('jenis', 'tambah')
            ->where('sumber', 'walkin')
            ->whereDate('tanggal', $tanggal)
            ->count();
    }

    private function countPenukaran($tanggal)
    {
        return PoinTransaksi::where('jenis', 'kurang')
            ->where('sumber', 'penukaran')
            ->whereDate('tanggal', $tanggal)
            ->count();
    }

    /* ===================== SIDEBAR ===================== */
    private function getLayananTerlaris($tanggal)
    {
        return DB::table('detail_reservasi')
            ->join('reservasi', 'reservasi.id_reservasi', '=', 'detail_reservasi.id_reservasi')
            ->join('layanan', 'layanan.id_layanan', '=', 'detail_reservasi.id_layanan')
            ->whereDate('reservasi.tanggal_reservasi', $tanggal)
            ->groupBy('layanan.nama_layanan')
            ->select('layanan.nama_layanan', DB::raw('COUNT(*) as total'))
            ->limit(5)
            ->get();
    }

    private function getTopPelanggan($tanggal)
    {
        return PoinTransaksi::whereDate('tanggal', $tanggal)
            ->with('pelanggan')
            ->groupBy('id_pelanggan')
            ->select('id_pelanggan', DB::raw('COUNT(*) as total'))
            ->limit(5)
            ->get()
            ->map(fn ($p) => [
                'nama'  => $p->pelanggan->nama_pelanggan ?? '-',
                'total' => $p->total,
            ]);
    }
}
