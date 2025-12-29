<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservasi;
use Carbon\Carbon;

class AutoCancelReservasi extends Command
{
    protected $signature = 'reservasi:auto-cancel';
    protected $description = 'Auto batalkan reservasi yang tidak hadir sampai jam lewat';

    public function handle()
    {
        $now = Carbon::now();

        $reservasi = Reservasi::where('status', 'menunggu')
            ->where(function ($q) use ($now) {
                $q->whereDate('tanggal_reservasi', '<', $now->toDateString())
                  ->orWhere(function ($qq) use ($now) {
                      $qq->whereDate('tanggal_reservasi', $now->toDateString())
                         ->where('jam_reservasi', '<=', $now->format('H:i'));
                  });
            })
            ->get();

        foreach ($reservasi as $r) {
            $r->update(['status' => 'batal']);
        }

        return Command::SUCCESS;
    }
}
