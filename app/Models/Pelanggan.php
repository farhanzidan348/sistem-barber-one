<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\PoinTransaksi;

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
     * ============================
     * RELATION
     * ============================
     */
    public function poinTransaksi()
    {
        return $this->hasMany(PoinTransaksi::class, 'id_pelanggan', 'id_pelanggan');
    }

  public function getTotalPoinAttribute()
{
    return (int) $this->poinTransaksi()
        ->selectRaw("
            COALESCE(SUM(
                CASE 
                    WHEN jenis = 'tambah' THEN poin_perubahan
                    WHEN jenis = 'kurang' THEN -poin_perubahan
                    ELSE 0
                END
            ), 0) as total
        ")
        ->value('total');
}

public function cukupPoin(int $dibutuhkan): bool
{
    return $this->total_poin >= $dibutuhkan;
}

}
