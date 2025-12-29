<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservasiStoreRequest;
use App\Models\{
    Reservasi,
    DetailReservasi,
    Layanan,
    PoinTransaksi
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    /* ============================================================
     |  FORM RESERVASI — PELANGGAN
     |============================================================ */
    public function create()
    {
        $jamList = [];
        for ($i = 10; $i <= 23; $i++) {
            $jamList[] = sprintf("%02d:00", $i);
        }

        return view('pelanggan.reservasi.create', [
            'layanans' => Layanan::orderBy('nama_layanan')->get(),
            'jamList'  => $jamList,
        ]);
    }

    /* ============================================================
     |  API: JAM TERPAKAI
     |============================================================ */
    public function jamTerpakai(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date'
    ]);

    $blocked = $this->jamTerpakaiInternal($request->tanggal);

    return response()->json([
        'blocked' => $blocked
    ]);
}

    /* ============================================================
     |  INTERNAL — HITUNG JAM TERBLOKIR
     |============================================================ */
   private function jamTerpakaiInternal($tanggal)
{
    $reservasi = Reservasi::with(['detail'])
        ->whereDate('tanggal_reservasi', $tanggal)
        ->whereIn('status', ['menunggu', 'hadir']) // 🔥 PENTING
        ->get();

    $jamBlocked = [];

    foreach ($reservasi as $r) {

        $durasiTotal = $r->detail->sum('durasi'); // menit
        $durasiJam   = ceil($durasiTotal / 60);

        $start = (int) substr($r->jam_reservasi, 0, 2);
        $end   = $start + $durasiJam;

        for ($i = $start; $i < $end; $i++) {
            $jamBlocked[] = sprintf('%02d:00', $i);
        }
    }

    return array_values(array_unique($jamBlocked));
}

    /* ============================================================
     |  SIMPAN RESERVASI — PELANGGAN
     |============================================================ */
    public function store(ReservasiStoreRequest $r)
    {
        $pelanggan  = Auth::guard('pelanggan')->user();
        $data       = $r->validated();
        $layananIds = json_decode($data['layanan'], true);

        if (in_array(
            $data['jam_reservasi'],
            $this->jamTerpakaiInternal($data['tanggal_reservasi'])
        )) {
            return back()->with('error', 'Jam bentrok!')->withInput();
        }

        DB::transaction(function () use ($data, $pelanggan, $layananIds) {

            $res = Reservasi::create([
                'id_pelanggan'      => $pelanggan->id_pelanggan,
                'tanggal_reservasi' => $data['tanggal_reservasi'],
                'jam_reservasi'     => $data['jam_reservasi'],
                'status'            => 'menunggu',
                'total_harga'       => 0,
            ]);

            $totalHarga = 0;

            foreach ($layananIds as $id) {
                $lyn = Layanan::findOrFail($id);
                $totalHarga += $lyn->harga;

                DetailReservasi::create([
                    'id_reservasi' => $res->id_reservasi,
                    'id_layanan'   => $lyn->id_layanan,
                    'harga'        => $lyn->harga,
                    'subtotal'     => $lyn->harga,
                    'durasi'       => $lyn->durasi,
                ]);
            }

            $res->update(['total_harga' => $totalHarga]);
        });

        return redirect()
            ->route('pelanggan.reservasi.riwayat')
            ->with('success', 'Reservasi berhasil dibuat!');
    }

    /* ============================================================
     |  RIWAYAT — PELANGGAN
     |============================================================ */
    public function riwayat()
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $data = Reservasi::with(['detail.layanan'])
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id_reservasi')
            ->get();

        return view('pelanggan.reservasi.riwayat', compact('data'));
    }

    /* ============================================================
     |  ADMIN — LIST
     |============================================================ */
    public function index(Request $request)
{
    $query = Reservasi::with(['pelanggan', 'detail.layanan']);

    // 🔍 FILTER TANGGAL (FULL DATE)
    if ($request->filled('tanggal')) {
        $query->whereDate('tanggal_reservasi', $request->tanggal);
    }

    // 🔍 FILTER BULAN (PASTIKAN BUKAN "Semua")
    if ($request->filled('bulan') && $request->bulan !== 'Semua') {
        $query->whereMonth('tanggal_reservasi', $request->bulan);
    }

    // 🔍 FILTER TAHUN (PASTI NUMERIC)
    if ($request->filled('tahun')) {
        $query->whereYear('tanggal_reservasi', $request->tahun);
    }

    // 🔍 FILTER NAMA PELANGGAN
    if ($request->filled('search')) {
        $query->whereHas('pelanggan', function ($q) use ($request) {
            $q->where('nama_pelanggan', 'like', '%'.$request->search.'%');
        });
    }

    $data = $query
        ->orderByDesc('id_reservasi')
        ->get();

    return view('admin.reservasi.index', [
        'data'          => $data,
        'filterTanggal' => $request->tanggal,
        'filterBulan'   => $request->bulan,
        'filterTahun'   => $request->tahun,
        'search'        => $request->search,
    ]);
}


    /* ============================================================
     |  ADMIN — DETAIL
     |============================================================ */
    public function detail($id)
    {
        $reservasi = Reservasi::with(['pelanggan','detail.layanan'])
            ->findOrFail($id);

        return view('admin.reservasi.detail', compact('reservasi'));
    }

    /* ============================================================
     |  ADMIN — UPDATE STATUS + POIN (FINAL & TERKUNCI)
     |============================================================ */
    public function setStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,hadir,selesai,batal'
        ]);

        $reservasi = Reservasi::with(['detail.layanan', 'pelanggan'])
            ->findOrFail($id);

        DB::transaction(function () use ($request, $reservasi) {

            /* ========= JIKA STATUS SELESAI ========= */
            if ($request->status === 'selesai' && $reservasi->status === 'hadir') {

                $sudahAda = PoinTransaksi::where('sumber', 'reservasi')
                    ->where('id_sumber', $reservasi->id_reservasi)
                    ->exists();

                if (!$sudahAda) {

                    $totalPoin = $reservasi->detail->sum(
                        fn($d) => $d->layanan->poin_didapat
                    );

                    $saldoTerakhir = PoinTransaksi::where(
                        'id_pelanggan',
                        $reservasi->id_pelanggan
                    )->orderByDesc('id_transaksi')
                     ->value('poin_total') ?? 0;

                    $saldoBaru = $saldoTerakhir + $totalPoin;

                    PoinTransaksi::create([
                        'id_pelanggan'   => $reservasi->id_pelanggan,
                        'jenis'          => 'tambah',
                        'sumber'         => 'reservasi',
                        'id_sumber'      => $reservasi->id_reservasi,
                        'poin_perubahan' => $totalPoin,
                        'poin_total'     => $saldoBaru,
                        'deskripsi'      => 'Poin dari reservasi #' . $reservasi->id_reservasi,
                        'tanggal'        => Carbon::today()->toDateString(),
                        'jam'            => Carbon::now()->format('H:i:s'),
                    ]);

                    $reservasi->pelanggan->update([
                        'total_poin' => $saldoBaru
                    ]);
                }
            }

            /* ========= UPDATE STATUS ========= */
            $reservasi->update([
                'status' => $request->status
            ]);
        });

        return back()->with('success', 'Status reservasi berhasil diperbarui.');
    }

    /* ============================================================
     |  BATAL — PELANGGAN
     |============================================================ */
    public function batal($id)
    {
        $r = Reservasi::where('id_reservasi', $id)
            ->where('id_pelanggan', Auth::guard('pelanggan')->id())
            ->firstOrFail();

        if ($r->status !== 'menunggu') {
            return response()->json(['message' => 'Reservasi tidak dapat dibatalkan.']);
        }

        $r->update(['status' => 'batal']);

        return response()->json(['message' => 'Reservasi berhasil dibatalkan!']);
    }
}
