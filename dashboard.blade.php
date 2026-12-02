
@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

<h2>Selamat Datang di RentCar!</h2>
<p>Kelola penyewaan mobil dan motor dengan mudah melalui sistem ini.</p>

<div class="stats">

    <div class="card">
        <div>Total Pelanggan</div>
        <div class="number">{{ $totalPelanggan }}</div>
        <a href="{{ route('pelanggan.index') }}">Lihat pelanggan</a>
    </div>

    <div class="card">
        <div>Total Kendaraan</div>
        <div class="number">{{ $totalKendaraan }}</div>
        <a href="{{ route('kendaraan.index') }}">Lihat kendaraan</a>
    </div>

    <div class="card">
        <div>Total Penyewaan</div>
        <div class="number">{{ $totalPenyewaan }}</div>
        <a href="{{ route('penyewaan.index') }}">Lihat penyewaan</a>
    </div>

</div>

<div class="card">
    <h3>Transaksi Penyewaan Terbaru</h3>

    <table>
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Kendaraan</th>
                <th>Tanggal Sewa</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($penyewaanTerbaru as $p)
                <tr>
                    <td>{{ $p->pelanggan->nama }}</td>
                    <td>{{ $p->kendaraan->nama_kendaraan }}</td>
                    <td>{{ $p->tanggal_sewa }}</td>
                    <td>{{ $p->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
