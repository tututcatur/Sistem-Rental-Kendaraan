<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $fillable = [
        'nama_kendaraan',
        'jenis_kendaraan',
        'merek',
        'nomor_polisi',
        'tahun',
        'harga_sewa',
        'status',
    ];

    public function penyewaans(): HasMany
    {
        return $this->hasMany(Penyewaan::class);
    }
}
