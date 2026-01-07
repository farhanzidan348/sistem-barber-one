<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoyaltyProgramStoreRequest;
use App\Models\LoyaltyProgram;
use App\Models\Pelanggan;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class LoyaltyProgramController extends Controller
{
    /**
     * ===============================
     * LIST PROGRAM LOYALTY
     * ===============================
     */
    public function index()
    {
        return view('admin.loyalty.index', [
            'programs' => LoyaltyProgram::orderByDesc('id_program')->get(),
        ]);
    }

    /**
     * ===============================
     * SIMPAN PROGRAM + BROADCAST WA
     * ===============================
     */
    public function store(LoyaltyProgramStoreRequest $request, WhatsAppService $wa)
    {
        try {
            $program = LoyaltyProgram::create([
                'nama_program' => $request->nama_program,
                'syarat_poin'  => $request->syarat_poin,
                'reward'       => $request->reward,
                'deskripsi'    => $request->deskripsi,
            ]);

            // Broadcast WA (non blocking)
            foreach (Pelanggan::whereNotNull('no_telp')->cursor() as $pelanggan) {
                try {
                    $wa->sendLoyaltyProgram($pelanggan->no_telp, [
                        'nama'      => $program->nama_program,
                        'syarat'    => $program->syarat_poin,
                        'reward'    => $program->reward,
                        'deskripsi' => $program->deskripsi,
                    ]);
                } catch (\Throwable $e) {
                    Log::warning("WA gagal ke {$pelanggan->no_telp}: {$e->getMessage()}");
                }
            }

            return back()->with('success', 'Program loyalty berhasil dibuat & dikirim.');

        } catch (\Throwable $e) {
            Log::error('Gagal simpan loyalty: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan program loyalty.');
        }
    }
}
