<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->restrictOnDelete();

            $table->foreignId('kendaraan_id')
                ->constrained('kendaraans')
                ->restrictOnDelete();

            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->decimal('total_biaya', 12, 2);

            $table->enum('status', [
                'Menunggu',
                'Berlangsung',
                'Selesai',
                'Dibatalkan'
            ])->default('Menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};
