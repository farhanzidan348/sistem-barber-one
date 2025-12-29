<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyProgram extends Model
{
    use HasFactory;

    protected $table = 'loyalty_program';
    protected $primaryKey = 'id_program';
    public $timestamps = false;

    protected $fillable = [
        'nama_program',
        'syarat_poin',
        'reward',
        'deskripsi'
    ];

    public function penukaran()
{
    return $this->hasMany(PenukaranPoinLoyalty::class, 'id_program');
}

}
