<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyewaan;
use Carbon\Carbon;

class PenyewaanSeeder extends Seeder
{
    public function run(): void
    {
        Penyewaan::create([
            'pelanggan_id' => 1,
            'kendaraan_id' => 1,
            'tanggal_sewa' => '2026-10-01',
            'tanggal_kembali' => '2026-10-03',
            'total_biaya' => 1050000,
            'status' => 'Selesai',
        ]);
    }
}
