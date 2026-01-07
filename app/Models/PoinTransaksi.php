<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\LoyaltyProgram;

class PoinTransaksi extends Model
{
    protected $table = 'poin_transaksi';
    protected $primaryKey = 'id_transaksi';
    public $timestamps = false;

    protected $fillable = [
    'id_pelanggan',
    'jenis',
    'sumber',
    'id_sumber',
    'kode_tiket',
    'poin_perubahan',
    'deskripsi',
    'tanggal',
    'jam',
    'status_penggunaan', 
];

    /**
     * ======================================
     * AUTO SET TANGGAL & JAM (AMAN)
     * ======================================
     */
    protected static function booted()
    {
        static::creating(function ($model) {

            if (empty($model->tanggal)) {
                $model->tanggal = now()->toDateString();
            }

            if (empty($model->jam)) {
                $model->jam = now()->format('H:i:s');
            }
        });
    }

    /* ======================================
     * RELATIONSHIP
     * ====================================== */

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_sumber', 'id_layanan');
    }

    public function program()
    {
        return $this->belongsTo(LoyaltyProgram::class, 'id_sumber', 'id_program');
    }

    /* ======================================
     * HELPER / FORMATTER
     * ====================================== */

    public function isTambah(): bool
    {
        return $this->jenis === 'tambah';
    }

    public function isKurang(): bool
    {
        return $this->jenis === 'kurang';
    }

    public function isWalkin(): bool
    {
        return $this->sumber === 'walkin';
    }

    public function isReservasi(): bool
    {
        return $this->sumber === 'reservasi';
    }

    public function isPenukaran(): bool
    {
        return $this->sumber === 'penukaran';
    }

    public function getJamShortAttribute(): ?string
    {
        return $this->jam ? substr($this->jam, 0, 5) : null;
    }

    public function getLabelJenisAttribute(): string
    {
        return match ($this->jenis) {
            'tambah' => 'Tambah Poin',
            'kurang' => 'Penukaran',
            default  => '-',
        };
    }

    public function getBadgeColorAttribute(): string
    {
        return match ($this->jenis) {
            'tambah' => 'success',
            'kurang' => 'danger',
            default  => 'secondary',
        };
    }

   public function sudahDigunakan(): bool
{
    return $this->status_penggunaan === 'digunakan';
}

public function getStatusLabelAttribute(): string
{
    return $this->sudahDigunakan()
        ? 'Sudah Digunakan'
        : 'Belum Digunakan';
}

public function getStatusBadgeAttribute(): string
{
    return $this->sudahDigunakan()
        ? 'success'
        : 'warning';
}

}
