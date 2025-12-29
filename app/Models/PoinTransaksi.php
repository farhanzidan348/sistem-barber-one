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

    /**
     * Kolom yang boleh diisi
     */
    protected $fillable = [
        'id_pelanggan',
        'jenis',            // tambah | kurang
        'sumber',           // reservasi | walkin | penukaran
        'id_sumber',        // id_layanan / id_program
        'poin_perubahan',
        'poin_total',
        'deskripsi',
        'tanggal',
        'jam',
    ];

    /* =====================================================
     | RELATIONSHIP
     ===================================================== */

    /**
     * Relasi ke pelanggan
     */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    /**
     * Relasi ke layanan (walk-in)
     */
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_sumber', 'id_layanan');
    }

    /**
     * Relasi ke program loyalty (penukaran)
     */
    public function program()
    {
        return $this->belongsTo(LoyaltyProgram::class, 'id_sumber', 'id_program');
    }

    /* =====================================================
     | HELPER BOOLEAN
     ===================================================== */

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

    /* =====================================================
     | ACCESSOR (UNTUK UI)
     ===================================================== */

    /**
     * Jam format HH:mm
     */
    public function getJamShortAttribute(): ?string
    {
        return $this->jam ? substr($this->jam, 0, 5) : null;
    }

    /**
     * Label jenis transaksi
     */
    public function getLabelJenisAttribute(): string
    {
        return match ($this->jenis) {
            'tambah' => 'Tambah Poin',
            'kurang' => 'Penukaran',
            default => '-',
        };
    }

    /**
     * Warna badge berdasarkan jenis
     */
    public function getBadgeColorAttribute(): string
    {
        return match ($this->jenis) {
            'tambah' => 'success',
            'kurang' => 'danger',
            default => 'secondary',
        };
    }
}
