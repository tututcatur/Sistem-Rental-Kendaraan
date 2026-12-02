
@extends('layouts.app')

@section('title', $penyewaan->exists ? 'Edit Penyewaan' : 'Tambah Penyewaan')
@section('heading', 'Form Transaksi Penyewaan')

@section('content')

<div class="card">

    <h2>{{ $penyewaan->exists ? 'Edit Penyewaan' : 'Tambah Penyewaan' }}</h2>

    <form action="{{ $penyewaan->exists
        ? route('penyewaan.update', $penyewaan)
        : route('penyewaan.store') }}" method="POST">

        @csrf

        @if($penyewaan->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Nama Pelanggan</label>
            <select name="pelanggan_id" required>
                <option value="">-- Pilih Pelanggan --</option>

                @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}"
                        @selected(old('pelanggan_id', $penyewaan->pelanggan_id) == $pelanggan->id)>
                        {{ $pelanggan->nama }}
                    </option>
                @endforeach
            </select>
            @error('pelanggan_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Kendaraan</label>
            <select name="kendaraan_id" required>
                <option value="">-- Pilih Kendaraan --</option>

                @foreach($kendaraans as $kendaraan)
                    <option value="{{ $kendaraan->id }}"
                        @selected(old('kendaraan_id', $penyewaan->kendaraan_id) == $kendaraan->id)>
                        {{ $kendaraan->nama_kendaraan }}
                        - {{ $kendaraan->jenis_kendaraan }}
                        ({{ $kendaraan->nomor_polisi }})
                    </option>
                @endforeach
            </select>
            @error('kendaraan_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Sewa</label>
            <input type="date" name="tanggal_sewa"
                value="{{ old('tanggal_sewa', $penyewaan->tanggal_sewa) }}"
                required>
            @error('tanggal_sewa') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali"
                value="{{ old('tanggal_kembali', $penyewaan->tanggal_kembali) }}"
                required>
            @error('tanggal_kembali') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Status Penyewaan</label>
            <select name="status" required>
                @foreach(['Menunggu', 'Berlangsung', 'Selesai', 'Dibatalkan'] as $status)
                    <option value="{{ $status }}"
                        @selected(old('status', $penyewaan->status ?? 'Menunggu') == $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <p style="color:#2457a7">
            Total biaya akan dihitung otomatis berdasarkan lama penyewaan
            dan harga kendaraan per hari.
        </p>

        <button type="submit" class="btn primary">Simpan</button>

        <a href="{{ route('penyewaan.index') }}" class="btn danger">
            Kembali
        </a>

    </form>

</div>

@endsection
