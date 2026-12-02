<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::latest()->get();

        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        $kendaraan = new Kendaraan();

        return view('kendaraan.form', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kendaraan' => 'required|string|max:255',
            'jenis_kendaraan' => 'required|in:Mobil,Motor',
            'merek' => 'required|string|max:100',
            'nomor_polisi' => 'required|string|max:20|unique:kendaraans,nomor_polisi',
            'tahun' => 'required|integer|min:1990|max:' . date('Y'),
            'harga_sewa' => 'required|numeric|min:1',
            'status' => 'required|in:Tersedia,Perawatan',
        ]);

        Kendaraan::create($validated);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.form', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $validated = $request->validate([
            'nama_kendaraan' => 'required|string|max:255',
            'jenis_kendaraan' => 'required|in:Mobil,Motor',
            'merek' => 'required|string|max:100',
            'nomor_polisi' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kendaraans', 'nomor_polisi')->ignore($kendaraan->id),
            ],
            'tahun' => 'required|integer|min:1990|max:' . date('Y'),
            'harga_sewa' => 'required|numeric|min:1',
            'status' => 'required|in:Tersedia,Perawatan',
        ]);

        $kendaraan->update($validated);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->penyewaans()->exists()) {
            return back()->with(
                'error',
                'Kendaraan tidak dapat dihapus karena memiliki riwayat penyewaan.'
            );
        }

        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus!');
    }
}
