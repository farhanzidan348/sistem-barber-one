<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected string $token;
    protected string $endpoint;

    public function __construct()
    {
        $this->token   = env('FONNTE_TOKEN', '');
        $this->endpoint= env('FONNTE_ENDPOINT', 'https://api.fonnte.com/send');
    }

    /** Kirim pesan WA generic */
    public function send(string $phone, string $message): bool
    {
        if (!$phone || !$message) return false;

        $resp = Http::withHeaders(['Authorization' => $this->token])
            ->asForm()
            ->post($this->endpoint, [
                'target'  => $phone,
                'message' => $message,
            ]);

        return $resp->successful();
    }

    /** Notifikasi: Konfirmasi Reservasi */
    public function sendReservationConfirmation(string $phone, array $payload): bool
    {
        $msg = "Halo {$payload['nama']}, reservasi kamu kami terima ✅\n"
             . "Tanggal: {$payload['tanggal']}\n"
             . "Jam: {$payload['jam']}\n"
             . "Total: Rp " . number_format($payload['total'], 0, ',', '.') . "\n"
             . "Kode: #{$payload['kode']}\n"
             . "Sampai jumpa di barbershop kami 💈";
        return $this->send($phone, $msg);
    }

    /** Notifikasi: Broadcast Program Loyalty */
    public function sendLoyaltyProgram(string $phone, array $program): bool
    {
        $msg = "🎁 Program Loyalty Baru: {$program['nama']}\n"
             . "Syarat: {$program['syarat']} poin\n"
             . "Reward: {$program['reward']}\n"
             . ($program['deskripsi'] ? "Detail: {$program['deskripsi']}\n" : "")
             . "Klaim di outlet kami ya!";
        return $this->send($phone, $msg);
    }

    /** Pengingat H-1 Reservasi */
    public function sendReservationReminder(string $phone, array $payload): bool
    {
        $msg = "Pengingat Reservasi 💈\n"
             . "Besok {$payload['tanggal']} pukul {$payload['jam']}.\n"
             . "Kode: #{$payload['kode']}\n"
             . "Sampai bertemu!";
        return $this->send($phone, $msg);
    }

    /** Notifikasi poin bertambah */
    public function sendPointAdded(string $phone, array $payload): bool
    {
        $msg = "Terima kasih, {$payload['nama']}! 🎉\n"
             . "Kamu mendapat +{$payload['poin']} poin.\n"
             . "Total poin: {$payload['total_poin']}.";
        return $this->send($phone, $msg);
    }
}
