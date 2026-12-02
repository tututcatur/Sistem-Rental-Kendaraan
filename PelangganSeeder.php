<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::insert([
            [
                'nama' => 'Andi Saputra',
                'email' => 'andi@gmail.com',
                'no_telepon' => '081234567890',
                'alamat' => 'Yogyakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'no_telepon' => '081234567891',
                'alamat' => 'Sleman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Citra Amelia',
                'email' => 'citra@gmail.com',
                'no_telepon' => '081234567892',
                'alamat' => 'Bantul',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
