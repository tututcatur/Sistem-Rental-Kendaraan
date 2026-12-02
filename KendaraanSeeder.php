<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kendaraan;

class KendaraanSeeder extends Seeder
{
    public function run(): void
    {
        Kendaraan::insert([
            [
                'nama_kendaraan' => 'Avanza',
                'jenis_kendaraan' => 'Mobil',
                'merek' => 'Toyota',
                'nomor_polisi' => 'AB 1234 CD',
                'tahun' => 2023,
                'harga_sewa' => 350000,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kendaraan' => 'Brio',
                'jenis_kendaraan' => 'Mobil',
                'merek' => 'Honda',
                'nomor_polisi' => 'AB 2345 EF',
                'tahun' => 2022,
                'harga_sewa' => 300000,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kendaraan' => 'Vario 160',
                'jenis_kendaraan' => 'Motor',
                'merek' => 'Honda',
                'nomor_polisi' => 'AB 3456 GH',
                'tahun' => 2024,
                'harga_sewa' => 100000,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kendaraan' => 'NMAX',
                'jenis_kendaraan' => 'Motor',
                'merek' => 'Yamaha',
                'nomor_polisi' => 'AB 4567 IJ',
                'tahun' => 2023,
                'harga_sewa' => 150000,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
