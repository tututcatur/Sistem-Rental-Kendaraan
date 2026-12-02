<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kendaraan');
            $table->enum('jenis_kendaraan', ['Mobil', 'Motor']);
            $table->string('merek');
            $table->string('nomor_polisi', 20)->unique();
            $table->unsignedSmallInteger('tahun');
            $table->decimal('harga_sewa', 12, 2);
            $table->enum('status', ['Tersedia', 'Perawatan'])
                ->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
