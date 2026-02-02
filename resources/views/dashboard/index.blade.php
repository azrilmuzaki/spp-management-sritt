@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center pt-4 pb-3 mb-4">
        <div>
            <h1 class="h2 mb-1 fw-bold text-dark">
                <i class="bi bi-speedometer2 text-primary"></i> Dashboard
            </h1>
            <p class="text-muted mb-0">Selamat datang di Sistem Pembayaran SPP</p>
        </div>
            <span class="badge bg-light text-dark px-3 py-2">
                <i class="bi bi-calendar-event me-1"></i> {{ date('d F Y') }}
            </span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="stat-card card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL SISWA</p>
                            <h2 class="mb-0 fw-bold display-5">{{ $totalSiswa }}</h2>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top border-white border-opacity-25">
                        <small class="opacity-75">
                            <i class="bi bi-graph-up me-1"></i> Siswa aktif terdaftar
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL KELAS</p>
                            <h2 class="mb-0 fw-bold display-5">{{ $totalKelas }}</h2>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-door-open-fill"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top border-white border-opacity-25">
                        <small class="opacity-75">
                            <i class="bi bi-building me-1"></i> Ruang kelas tersedia
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">PROGRAM STUDI</p>
                            <h2 class="mb-0 fw-bold display-5">{{ $totalProdi }}</h2>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top border-white border-opacity-25">
                        <small class="opacity-75">
                            <i class="bi bi-bookmark-check me-1"></i> Jurusan aktif
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL SALDO</p>
                            <h3 class="mb-0 fw-bold">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h3>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top border-white border-opacity-25">
                        <small class="opacity-75">
                            <i class="bi bi-cash-stack me-1"></i> Akumulasi dana
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Summary -->
    <div class="row mb-4 g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="bi bi-graph-up-arrow text-success fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 fw-semibold">Total Transaksi Bulan Ini</h6>
                            <h3 class="mb-0 fw-bold text-success">Rp {{ number_format($totalTransaksiBulanan, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i class="bi bi-calendar-check me-1"></i> Periode {{ date('F Y') }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 fw-semibold">Siswa Belum Lunas</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ $belumLunas }} Siswa</h3>
                        </div>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: 35%"></div>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i class="bi bi-clock-history me-1"></i> Perlu ditindaklanjuti
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions & Quick Actions Row -->
    <div class="row mb-4 g-3">
        <!-- Recent Transactions -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-clock-history text-primary"></i> Transaksi Terbaru
                        </h5>
                        <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($transaksiTerbaru->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                            <p class="text-muted mb-0">Belum ada transaksi</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4 py-3 border-0 text-muted fw-semibold">Siswa</th>
                                        <th class="py-3 border-0 text-muted fw-semibold">Periode</th>
                                        <th class="py-3 border-0 text-muted fw-semibold">Nominal</th>
                                        <th class="py-3 border-0 text-muted fw-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksiTerbaru as $item)
                                    <tr>
                                        <td class="px-4 align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2">
                                                    <i class="bi bi-person-fill text-primary"></i>
                                                </div>
                                                <span class="fw-semibold">{{ $item->siswa->nama }}</span>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge bg-info bg-opacity-10 text-info">
                                                {{ $item->nama_bulan }} {{ $item->tahun }}
                                            </span>
                                        </td>
                                        <td class="align-middle fw-semibold text-success">
                                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                        </td>
                                        <td class="align-middle">
                                            @if(strtolower($item->status) == 'lunas')
                                                <span class="badge rounded-pill bg-success">
                                                    <i class="bi bi-check-circle me-1"></i> Lunas
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-danger">
                                                    <i class="bi bi-clock me-1"></i> Belum Lunas
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-lightning-charge text-warning"></i> Aksi Cepat
                    </h5>
                </div>
                <div class="card-body p-3">
                    <div class="d-grid gap-2">
                        <a href="{{ route('pembayaran.create') }}" class="btn btn-primary btn-action shadow-sm">
                            <div class="d-flex align-items-center">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                                    <i class="bi bi-plus-circle fs-5"></i>
                                </div>
                                <div class="text-start">
                                    <div class="fw-semibold">Tambah Pembayaran</div>
                                    <small class="opacity-75">Catat pembayaran baru</small>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('siswa.create') }}" class="btn btn-success btn-action shadow-sm">
                            <div class="d-flex align-items-center">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                                    <i class="bi bi-person-plus fs-5"></i>
                                </div>
                                <div class="text-start">
                                    <div class="fw-semibold">Tambah Siswa</div>
                                    <small class="opacity-75">Daftarkan siswa baru</small>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('laporan.index') }}" class="btn btn-info btn-action shadow-sm">
                            <div class="d-flex align-items-center">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                                    <i class="bi bi-file-earmark-text fs-5"></i>
                                </div>
                                <div class="text-start">
                                    <div class="fw-semibold">Lihat Laporan</div>
                                    <small class="opacity-75">Analisis pembayaran</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Reports Row -->
    <div class="row mb-4 g-3">
        <!-- Transaction Per Year -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-calendar3 text-success"></i> Transaksi Per Tahun
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($transaksiPerTahun->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                            <p class="text-muted mb-0">Belum ada transaksi</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4 py-3 border-0 text-muted fw-semibold">Tahun</th>
                                        <th class="py-3 border-0 text-muted fw-semibold">Jumlah</th>
                                        <th class="py-3 border-0 text-muted fw-semibold">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksiPerTahun as $item)
                                    <tr>
                                        <td class="px-4 align-middle">
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                                <i class="bi bi-calendar-check me-1"></i> {{ $item->tahun }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge bg-secondary bg-opacity-10 text-dark">
                                                {{ $item->jumlah }} transaksi
                                            </span>
                                        </td>
                                        <td class="align-middle fw-bold text-success">
                                            Rp {{ number_format($item->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Transaction Per Month -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-bar-chart text-info"></i> Transaksi Tahun {{ $tahunAktif }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($transaksiPerBulan->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                            <p class="text-muted mb-0">Belum ada transaksi</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4 py-3 border-0 text-muted fw-semibold">Bulan</th>
                                        <th class="py-3 border-0 text-muted fw-semibold">Jumlah</th>
                                        <th class="py-3 border-0 text-muted fw-semibold">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksiPerBulan as $item)
                                        @if($item->total > 0)
                                        <tr>
                                            <td class="px-4 align-middle">
                                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                                    <i class="bi bi-calendar-month me-1"></i> {{ $bulanNama[$item->bulan] ?? $item->bulan }}
                                                </span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge bg-secondary bg-opacity-10 text-dark">
                                                    {{ $item->jumlah }} transaksi
                                                </span>
                                            </td>
                                            <td class="align-middle fw-bold text-success">
                                                Rp {{ number_format($item->total, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Stat Cards Animation */
    .stat-card {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        transition: left 0.5s ease;
    }
    
    .stat-card:hover::before {
        left: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }
    
    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.3;
    }

    /* Card Hover Effects */
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1) !important;
    }

    /* Button Actions */
    .btn-action {
        padding: 1rem;
        text-align: left;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-action:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2) !important;
    }

    /* Table Enhancements */
    .table tbody tr {
        transition: background-color 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }

    /* Progress Bar Animation */
    .progress-bar {
        transition: width 1s ease;
    }

    /* Badge Enhancements */
    .badge {
        font-weight: 500;
        padding: 0.5rem 0.75rem;
    }

    /* Form Elements */
    .form-select, .form-control {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }
    
    .form-select:focus, .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    /* Button Styles */
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .btn-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(17, 153, 142, 0.4);
    }
    
    .btn-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
    }
    
    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 172, 254, 0.4);
    }

    /* Smooth Scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .stat-card .display-5 {
            font-size: 2rem;
        }
        
        .stat-icon {
            font-size: 2rem;
        }
    }
</style>

<script>
    // Animate numbers on load
    document.addEventListener('DOMContentLoaded', function() {
        const stats = document.querySelectorAll('.stat-card h2, .stat-card h3');
        
        stats.forEach(stat => {
            const text = stat.textContent;
            if (text.includes('Rp')) return; // Skip currency
            
            const number = parseInt(text.replace(/\D/g, ''));
            if (isNaN(number)) return;
            
            let current = 0;
            const increment = number / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= number) {
                    stat.textContent = number;
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(current);
                }
            }, 20);
        });

        // Animate progress bars
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0';
            setTimeout(() => {
                bar.style.width = width;
            }, 100);
        });
    });
</script>
@endsection