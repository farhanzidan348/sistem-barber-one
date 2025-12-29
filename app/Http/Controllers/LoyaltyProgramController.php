<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoyaltyProgramStoreRequest;
use App\Models\{LoyaltyProgram, Pelanggan};
use App\Services\WhatsAppService;

class LoyaltyProgramController extends Controller
{
    /** List + form buat program */
    public function index()
    {
        return view('admin.loyalty.index', [
            'programs' => LoyaltyProgram::orderByDesc('id_program')->get(),
        ]);
    }

    /** Simpan program + broadcast WA (Notifikasi 2) */
    public function store(LoyaltyProgramStoreRequest $r, WhatsAppService $wa)
    {
        $program = LoyaltyProgram::create($r->validated());

        foreach (Pelanggan::whereNotNull('no_telp')->cursor() as $p) {
            $wa->sendLoyaltyProgram($p->no_telp, [
                'nama'      => $program->nama_program,
                'syarat'    => $program->syarat_poin,
                'reward'    => $program->reward,
                'deskripsi' => $program->deskripsi,
            ]);
        }

        return back()->with('success','Program loyalty dibuat & broadcast WA terkirim.');
    }
}
