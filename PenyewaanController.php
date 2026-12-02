<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Pelanggan;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class PenyewaanController extends Controller
{
    public function index()
    {
        $penyewaans = Penyewaan::with(['pelanggan', 'kendaraan'])
            ->latest()
            ->get();

        return view('penyewaan.index', compact('penyewaans'));
    }

    public function create()
    {
        $penyewaan = new Penyewaan();
        $pelanggans = Pelanggan::all();
        $kendaraans = Kendaraan::where('status', 'Tersedia')->get();

        return view('penyewaan.form', compact(
            'penyewaan',
            'pelanggans',
            'kendaraans'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'status' => [
                'required',
                Rule::in(['Menunggu', 'Berlangsung', 'Selesai', 'Dibatalkan']),
            ],
        ]);

        $kendaraan = Kendaraan::findOrFail($validated['kendaraan_id']);

        if ($kendaraan->status !== 'Tersedia') {
            return back()->withInput()->withErrors([
                'kendaraan_id' => 'Kendaraan sedang dalam perawatan.',
            ]);
        }

        if ($this->jadwalBentrok($validated)) {
            return back()->withInput()->withErrors([
                'kendaraan_id' => 'Kendaraan sudah disewa pada tanggal tersebut.',
            ]);
        }

        $hari = Carbon::parse($validated['tanggal_sewa'])
            ->diffInDays(Carbon::parse($validated['tanggal_kembali'])) + 1;

        $validated['total_biaya'] = $hari * $kendaraan->harga_sewa;

        Penyewaan::create($validated);

        return redirect()->route('penyewaan.index')
            ->with('success', 'Transaksi penyewaan berhasil ditambahkan!');
    }

    public function edit(Penyewaan $penyewaan)
    {
        $pelanggans = Pelanggan::all();

        $kendaraans = Kendaraan::where('status', 'Tersedia')
            ->orWhere('id', $penyewaan->kendaraan_id)
            ->get();

        return view('penyewaan.form', compact(
            'penyewaan',
            'pelanggans',
            'kendaraans'
        ));
    }

    public function update(Request $request, Penyewaan $penyewaan)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'status' => [
                'required',
                Rule::in(['Menunggu', 'Berlangsung', 'Selesai', 'Dibatalkan']),
            ],
        ]);

        $kendaraan = Kendaraan::findOrFail($validated['kendaraan_id']);

        if ($kendaraan->status !== 'Tersedia') {
            return back()->withInput()->withErrors([
                'kendaraan_id' => 'Kendaraan sedang dalam perawatan.',
            ]);
        }

        if ($this->jadwalBentrok($validated, $penyewaan->id)) {
            return back()->withInput()->withErrors([
                'kendaraan_id' => 'Kendaraan sudah disewa pada tanggal tersebut.',
            ]);
        }

        $hari = Carbon::parse($validated['tanggal_sewa'])
            ->diffInDays(Carbon::parse($validated['tanggal_kembali'])) + 1;

        $validated['total_biaya'] = $hari * $kendaraan->harga_sewa;

        $penyewaan->update($validated);

        return redirect()->route('penyewaan.index')
            ->with('success', 'Transaksi penyewaan berhasil diperbarui!');
    }

    public function destroy(Penyewaan $penyewaan)
    {
        $penyewaan->delete();

        return redirect()->route('penyewaan.index')
            ->with('success', 'Transaksi penyewaan berhasil dihapus!');
    }

    private function jadwalBentrok(array $data, ?int $kecualiId = null): bool
    {
        if (!in_array($data['status'], ['Menunggu', 'Berlangsung'])) {
            return false;
        }

        return Penyewaan::where('kendaraan_id', $data['kendaraan_id'])
            ->whereIn('status', ['Menunggu', 'Berlangsung'])
            ->whereDate('tanggal_sewa', '<=', $data['tanggal_kembali'])
            ->whereDate('tanggal_kembali', '>=', $data['tanggal_sewa'])
            ->when($kecualiId, function ($query) use ($kecualiId) {
                $query->where('id', '!=', $kecualiId);
            })
            ->exists();
    }
}
