<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';
    protected $primaryKey = 'id_layanan';
    public $timestamps = false;

    protected $fillable = [
        'nama_layanan',
        'deskripsi',
        'harga',
        'durasi',       // ⬅ WAJIB
        'poin_didapat',
    ];

    public function detail()
    {
        return $this->hasMany(DetailReservasi::class, 'id_layanan');
    }
}
