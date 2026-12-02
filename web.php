<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\Penyewaan;

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PenyewaanController;

Route::get('/', function () {
    return view('dashboard', [
        'totalPelanggan' => Pelanggan::count(),
        'totalKendaraan' => Kendaraan::count(),
        'totalPenyewaan' => Penyewaan::count(),
        'penyewaanTerbaru' => Penyewaan::with([
            'pelanggan',
            'kendaraan'
        ])->latest()->take(5)->get(),
    ]);
})->name('dashboard');

Route::resource('pelanggan', PelangganController::class)
    ->except(['show']);

Route::resource('kendaraan', KendaraanController::class)
    ->except(['show']);

Route::resource('penyewaan', PenyewaanController::class)
    ->except(['show']);
