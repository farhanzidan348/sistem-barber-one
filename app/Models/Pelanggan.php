<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable
{
    use Notifiable;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    public $timestamps = false;

    protected $fillable = [
        'nama_pelanggan',
        'email',
        'no_telp',
        'alamat',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke tabel poin_transaksi
     */
    public function poinTransaksi()
    {
        return $this->hasMany(PoinTransaksi::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * TOTAL POIN (DARI poin_transaksi)
     * Tidak pakai kolom total_poin di tabel pelanggan
     */
    public function getTotalPoinAttribute()
    {
        return $this->poinTransaksi()->sum('poin_perubahan');
    }
}
