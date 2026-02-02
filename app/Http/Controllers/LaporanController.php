<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // Menampilkan laporan
    public function index(Request $request)
    {
        // Default bulan dan tahun saat ini
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));
        $status = $request->get('status', '');
        
        // Query untuk pembayaran
        $query = Pembayaran::with(['siswa.kelas', 'siswa.programStudi']);
        
        // Filter berdasarkan bulan jika dipilih
        if ($bulan) {
            $query->where('bulan', $bulan);
        }
        
        // Filter berdasarkan tahun jika dipilih
        if ($tahun) {
            $query->where('tahun', $tahun);
        }
        
        // Filter berdasarkan status jika dipilih
        if ($status) {
            $query->where('status', $status);
        }
        
        // Urutkan berdasarkan tanggal bayar
        $query->orderBy('tanggal_bayar', 'desc');
        
        $pembayaran = $query->get();
        
        // Total pemasukan bulan ini
        $totalPemasukan = $pembayaran->where('status', 'lunas')->sum('nominal');
        
        // Siswa yang belum bayar bulan ini
        $siswaQuery = Siswa::with(['kelas', 'programStudi']);
        
        if ($bulan && $tahun) {
            $siswaQuery->whereDoesntHave('pembayaran', function($query) use ($bulan, $tahun) {
                $query->where('bulan', $bulan)
                      ->where('tahun', $tahun);
            });
        }
        
        $siswaBelumBayar = $siswaQuery->get();
        
        // Data untuk select bulan dan tahun
        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        // Tahun dari 5 tahun lalu sampai tahun depan
        $tahunList = range(date('Y') - 5, date('Y') + 1);
        
        return view('laporan.index', compact(
            'pembayaran',
            'totalPemasukan',
            'siswaBelumBayar',
            'bulan',
            'tahun',
            'status',
            'bulanList',
            'tahunList'
        ));
    }
    
    // Export laporan ke PDF (opsional)
    public function export(Request $request)
    {
        // Implementasi export PDF bisa ditambahkan di sini
        // Menggunakan library seperti dompdf atau barryvdh/laravel-dompdf
        
        return redirect()->route('laporan.index')
            ->with('info', 'Fitur export PDF sedang dalam pengembangan.');
    }
}
