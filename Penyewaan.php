<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penyewaan extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'kendaraan_id',
        'tanggal_sewa',
        'tanggal_kembali',
        'total_biaya',
        'status',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class);
    }
}
