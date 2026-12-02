@extends('layouts.app')

@section('title', 'Data Penyewaan')
@section('heading', 'Manajemen Penyewaan')

@section('content')

    <div class="card">

        <h2>Data Penyewaan</h2>
        <p>Daftar transaksi penyewaan mobil dan motor.</p>

        <a href="{{ route('penyewaan.create') }}" class="btn primary">
            + Tambah Penyewaan
        </a>

        <br><br>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penyewaans as $penyewaan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $penyewaan->pelanggan->nama }}</td>
                        <td>
                            {{ $penyewaan->kendaraan->nama_kendaraan }}
                            ({{ $penyewaan->kendaraan->jenis_kendaraan }})
                        </td>
                        <td>{{ $penyewaan->tanggal_sewa }}</td>
                        <td>{{ $penyewaan->tanggal_kembali }}</td>
                        <td>
                            Rp{{ number_format($penyewaan->total_biaya, 0, ',', '.') }}
                        </td>
                        <td>{{ $penyewaan->status }}</td>
                        <td>
                            <a href="{{ route('penyewaan.edit', $penyewaan) }}" class="btn warning">Edit</a>

                            <form action="{{ route('penyewaan.destroy', $penyewaan) }}" method="POST" style="display:inline"
                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Belum ada transaksi penyewaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection