<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\ProgramStudi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Data statistik
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();
        $totalProdi = ProgramStudi::count();
        
        // Total transaksi bulan ini
        $bulanIni = date('m');
        $tahunIni = date('Y');
        $totalTransaksiBulanan = Pembayaran::where('bulan', $bulanIni)
            ->where('tahun', $tahunIni)
            ->sum('nominal');
        
        // Jumlah siswa belum lunas - SEMUA DATA (tidak peduli bulan/tahun)
        $belumLunas = Pembayaran::where('status', 'belum_lunas')->count();
        
        // Total saldo (semua pembayaran)
        $totalSaldo = Pembayaran::sum('nominal');
    
    // Data transaksi terbaru (10 data terbaru)
    $transaksiTerbaru = Pembayaran::with(['siswa'])
        ->orderBy('tahun', 'desc')
        ->orderBy('bulan', 'desc')
        ->orderBy('tanggal_bayar', 'desc')
        ->limit(10)
        ->get();
    
    // Data per tahun
    $transaksiPerTahun = Pembayaran::select(
            'tahun',
            DB::raw('SUM(nominal) as total'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->groupBy('tahun')
        ->orderBy('tahun', 'desc')
        ->get();
    
    // Data per bulan untuk tahun dengan transaksi terbanyak
    $tahunAktif = $transaksiPerTahun->first()->tahun ?? date('Y');
    $transaksiPerBulan = Pembayaran::select(
            'bulan',
            DB::raw('SUM(nominal) as total'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->where('tahun', $tahunAktif)
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();
    
    // Format bulan
    $bulanNama = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    return view('dashboard.index', compact(
        'totalSiswa',
        'totalKelas',
        'totalProdi',
        'totalTransaksiBulanan',
        'belumLunas',           // ← INI SUDAH SEMUA YANG BELUM LUNAS
        'totalSaldo',
        'transaksiTerbaru',
        'transaksiPerTahun',
        'transaksiPerBulan',
        'tahunAktif',
        'bulanNama'
    ));


    }
}