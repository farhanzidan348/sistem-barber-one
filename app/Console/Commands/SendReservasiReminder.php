<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Reservasi;
use App\Services\WhatsAppService;

class SendReservasiReminder extends Command {
  protected $signature='reservasi:reminder';
  protected $description='Kirim pengingat WA H-1';
  public function handle(WhatsAppService $wa){
    $besok=now()->addDay()->toDateString();
    $list=Reservasi::with('pelanggan')
      ->whereDate('tanggal_reservasi',$besok)
      ->whereIn('status',['menunggu','proses'])->get();
    foreach($list as $r){
      if($r->pelanggan->no_telp)
        $wa->reservationReminder($r->pelanggan->no_telp,[
          'tanggal'=>$r->tanggal_reservasi,
          'jam'=>$r->jam_reservasi,
          'kode'=>$r->id_reservasi
        ]);
    }
    $this->info("Reminder terkirim: ".$list->count());
  }
}
