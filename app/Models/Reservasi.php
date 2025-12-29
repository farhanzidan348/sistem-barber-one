<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';
    public $timestamps = true; // 🔥 timestamps AKTIF

    protected $fillable = [
        'id_pelanggan',
        'tanggal_reservasi',
        'jam_reservasi',
        'status',
        'total_harga'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function detail()
    {
        return $this->hasMany(DetailReservasi::class, 'id_reservasi');
    }
}
