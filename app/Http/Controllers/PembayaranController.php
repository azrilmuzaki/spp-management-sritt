<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Menampilkan semua pembayaran
    public function index()
    {
        $pembayaran = Pembayaran::with('siswa.kelas')->get();
        $siswa = Siswa::all();
        
        return view('pembayaran.index', compact('pembayaran', 'siswa'));
    }

    public function create()
{
    // Untuk sementara redirect ke index
    return redirect()->route('pembayaran.index');
}

    // Menyimpan pembayaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'nominal' => 'required|numeric|min:0',
            'status' => 'required|in:lunas,belum_lunas',
            'tanggal_bayar' => 'required|date',
        ]);

        // Cek apakah sudah ada pembayaran untuk bulan dan tahun yang sama
        $existing = Pembayaran::where('siswa_id', $request->siswa_id)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->exists();
            
        if ($existing) {
            return redirect()->route('pembayaran.index')
                ->with('error', 'Sudah ada pembayaran untuk bulan dan tahun tersebut.');
        }

        Pembayaran::create($validated);
        
        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    // Mengupdate pembayaran
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'nominal' => 'required|numeric|min:0',
            'status' => 'required|in:lunas,belum_lunas',
            'tanggal_bayar' => 'required|date',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update($validated);
        
        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    // Menghapus pembayaran
    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();
        
        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus.');
    }
}