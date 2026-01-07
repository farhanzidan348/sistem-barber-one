<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservasiStoreRequest;
use App\Models\{
    Reservasi,
    DetailReservasi,
    Layanan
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

        return response()->json([
            'blocked' => $this->jamTerpakaiInternal($request->tanggal)
        ]);
    }

    /* ============================================================
     |  INTERNAL — HITUNG JAM TERBLOKIR (FIXED)
     |============================================================ */
    private function jamTerpakaiInternal($tanggal)
    {
        $reservasi = Reservasi::with(['detail'])
            ->whereDate('tanggal_reservasi', $tanggal)
            ->whereIn('status', ['menunggu', 'hadir']) // ✅ FIX
            ->get();

        $jamBlocked = [];

        foreach ($reservasi as $r) {
            $durasiTotal = $r->detail->sum('durasi');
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

        // ❗ CEK JAM SUDAH DIPAKAI
        $exists = Reservasi::whereDate('tanggal_reservasi', $data['tanggal_reservasi'])
            ->where('jam_reservasi', $data['jam_reservasi'])
            ->whereIn('status', ['menunggu', 'hadir'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Jam tersebut sudah dipesan. Silakan pilih jam lain.');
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

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_reservasi', $request->tanggal);
        }

        if ($request->filled('bulan') && $request->bulan !== 'Semua') {
            $query->whereMonth('tanggal_reservasi', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_reservasi', $request->tahun);
        }

        if ($request->filled('search')) {
            $query->whereHas('pelanggan', function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%' . $request->search . '%');
            });
        }

        return view('admin.reservasi.index', [
            'data'          => $query->orderByDesc('id_reservasi')->get(),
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
        $reservasi = Reservasi::with(['pelanggan', 'detail.layanan'])
            ->findOrFail($id);

        return view('admin.reservasi.detail', compact('reservasi'));
    }

    /* ============================================================
     |  ADMIN — UPDATE STATUS
     |============================================================ */
    public function setStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,hadir,selesai,batal'
        ]);

        $reservasi = Reservasi::findOrFail($id);

        if ($reservasi->status === 'selesai') {
            return back()->with('error', 'Reservasi sudah selesai.');
        }

        if ($reservasi->status === 'menunggu' && $request->status !== 'hadir') {
            return back()->with('error', 'Status tidak valid.');
        }

        if ($reservasi->status === 'hadir' && $request->status !== 'selesai') {
            return back()->with('error', 'Status tidak valid.');
        }

        $reservasi->update([
            'status' => $request->status
        ]);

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
            return response()->json([
                'message' => 'Reservasi tidak dapat dibatalkan.'
            ]);
        }

        $r->update(['status' => 'batal']);

        return response()->json([
            'message' => 'Reservasi berhasil dibatalkan!'
        ]);
    }
}
