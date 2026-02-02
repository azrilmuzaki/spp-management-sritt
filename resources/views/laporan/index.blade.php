@extends('layouts.app')

@section('title', 'Laporan Pembayaran')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center pt-4 pb-3 mb-4">
        <div>
            <h1 class="h2 mb-1 fw-bold text-dark">
                <i class="bi bi-file-earmark-bar-graph text-primary"></i> Laporan Pembayaran SPP
            </h1>
            <p class="text-muted mb-0">Kelola dan monitor pembayaran SPP siswa</p>
        </div>
        <div>
            <button class="btn btn-success shadow-sm" onclick="window.print()">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-funnel text-primary"></i> Filter Laporan
            </h5>
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('laporan.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark">
                        <i class="bi bi-calendar-month me-1"></i> Bulan
                    </label>
                    <select class="form-select" name="bulan">
                        <option value="">Semua Bulan</option>
                        @foreach($bulanList as $key => $namaBulan)
                        <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>
                            {{ $namaBulan }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-dark">
                        <i class="bi bi-calendar-event me-1"></i> Tahun
                    </label>
                    <select class="form-select" name="tahun">
                        <option value="">Semua Tahun</option>
                        @foreach($tahunList as $t)
                        <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">
                        <i class="bi bi-check-circle me-1"></i> Status Pembayaran
                    </label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75 fw-semibold">Total Pemasukan</p>
                            <h2 class="mb-0 fw-bold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-cash-coin display-6"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-white border-opacity-25">
                        <small class="opacity-75">
                            <i class="bi bi-arrow-up me-1"></i> Akumulasi pembayaran
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75 fw-semibold">Total Transaksi</p>
                            <h2 class="mb-0 fw-bold">{{ $pembayaran->count() }}</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-receipt display-6"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-white border-opacity-25">
                        <small class="opacity-75">
                            <i class="bi bi-graph-up me-1"></i> Jumlah pembayaran
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75 fw-semibold">Siswa Belum Bayar</p>
                            <h2 class="mb-0 fw-bold">{{ $siswaBelumBayar->count() }}</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-person-x display-6"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-white border-opacity-25">
                        <small class="opacity-75">
                            <i class="bi bi-exclamation-circle me-1"></i> Perlu ditindaklanjuti
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom-0 pt-3">
            <ul class="nav nav-pills mb-0" id="laporanTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2" id="pembayaran-tab" data-bs-toggle="tab" 
                            data-bs-target="#pembayaran" type="button" role="tab">
                        <i class="bi bi-table me-2"></i> Data Pembayaran
                    </button>
                </li>
                <li class="nav-item ms-2" role="presentation">
                    <button class="nav-link px-4 py-2" id="belumbayar-tab" data-bs-toggle="tab" 
                            data-bs-target="#belumbayar" type="button" role="tab">
                        <i class="bi bi-exclamation-triangle me-2"></i> Siswa Belum Bayar
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body p-0">
            <div class="tab-content" id="laporanTabContent">
                
                <!-- Tab 1: Data Pembayaran -->
                <div class="tab-pane fade show active" id="pembayaran" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3 text-muted fw-semibold">#</th>
                                    <th class="py-3 text-muted fw-semibold">Siswa</th>
                                    <th class="py-3 text-muted fw-semibold">NIS</th>
                                    <th class="py-3 text-muted fw-semibold">Kelas</th>
                                    <th class="py-3 text-muted fw-semibold">Program Studi</th>
                                    <th class="py-3 text-muted fw-semibold">Periode</th>
                                    <th class="py-3 text-muted fw-semibold">Tanggal Bayar</th>
                                    <th class="py-3 text-muted fw-semibold">Nominal</th>
                                    <th class="py-3 text-muted fw-semibold">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pembayaran as $item)
                                <tr>
                                    <td class="px-4 align-middle">{{ $loop->iteration }}</td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2">
                                                <i class="bi bi-person-fill text-primary"></i>
                                            </div>
                                            <span class="fw-semibold">{{ $item->siswa->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $item->siswa->nis }}</span>
                                    </td>
                                    <td class="align-middle">{{ $item->siswa->kelas->nama_kelas }}</td>
                                    <td class="align-middle">
                                        <small class="text-muted">{{ $item->siswa->programStudi->nama_prodi }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-info bg-opacity-10 text-info">
                                            {{ $item->nama_bulan }} {{ $item->tahun }}
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <small>{{ date('d/m/Y', strtotime($item->tanggal_bayar)) }}</small>
                                    </td>
                                    <td class="align-middle fw-semibold text-success">
                                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge rounded-pill bg-{{ $item->status == 'lunas' ? 'success' : 'warning' }}">
                                            <i class="bi bi-{{ $item->status == 'lunas' ? 'check-circle' : 'clock' }} me-1"></i>
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                            <p class="mb-0">Tidak ada data pembayaran untuk periode yang dipilih</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($pembayaran->count() > 0)
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="7" class="px-4 py-3 text-end fw-bold">TOTAL PEMASUKAN:</td>
                                    <td class="py-3 fw-bold text-success" colspan="2">
                                        Rp {{ number_format($pembayaran->sum('nominal'), 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
                
                <!-- Tab 2: Siswa Belum Bayar -->
                <div class="tab-pane fade" id="belumbayar" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3 text-muted fw-semibold">#</th>
                                    <th class="py-3 text-muted fw-semibold">NIS</th>
                                    <th class="py-3 text-muted fw-semibold">Nama Siswa</th>
                                    <th class="py-3 text-muted fw-semibold">Kelas</th>
                                    <th class="py-3 text-muted fw-semibold">Program Studi</th>
                                    <th class="py-3 text-muted fw-semibold">Status</th>
                                    <th class="py-3 text-muted fw-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswaBelumBayar as $item)
                                <tr>
                                    <td class="px-4 align-middle">{{ $loop->iteration }}</td>
                                    <td class="align-middle">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $item->nis }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-2">
                                                <i class="bi bi-person-fill text-warning"></i>
                                            </div>
                                            <span class="fw-semibold">{{ $item->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="align-middle">{{ $item->kelas->nama_kelas }}</td>
                                    <td class="align-middle">
                                        <small class="text-muted">{{ $item->programStudi->nama_prodi }}</small>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge rounded-pill bg-danger">
                                            <i class="bi bi-exclamation-circle me-1"></i> Belum Bayar
                                        </span>
                                        <small class="text-muted d-block mt-1">
                                            Periode: {{ $bulanList[$bulan] ?? 'Semua' }} {{ $tahun ?? 'Semua Tahun' }}
                                        </small>
                                    </td>
                                    <td class="align-middle text-center">
                                        <a href="{{ route('pembayaran.create') }}?siswa_id={{ $item->id }}&bulan={{ $bulan }}&tahun={{ $tahun }}" 
                                           class="btn btn-sm btn-primary shadow-sm">
                                            <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-success">
                                            <i class="bi bi-check-circle display-4 d-block mb-3"></i>
                                            <p class="mb-0 fw-semibold">Semua siswa sudah membayar untuk periode yang dipilih</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Per Kelas -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-bar-chart text-primary"></i> Ringkasan Per Kelas
            </h5>
        </div>
        <div class="card-body p-4">
            @php
                $ringkasanKelas = [];
                foreach($pembayaran as $p) {
                    $kelasId = $p->siswa->kelas_id;
                    $kelasNama = $p->siswa->kelas->nama_kelas;
                    
                    if(!isset($ringkasanKelas[$kelasId])) {
                        $ringkasanKelas[$kelasId] = [
                            'nama_kelas' => $kelasNama,
                            'total' => 0,
                            'jumlah' => 0
                        ];
                    }
                    
                    $ringkasanKelas[$kelasId]['total'] += $p->nominal;
                    $ringkasanKelas[$kelasId]['jumlah'] += 1;
                }
            @endphp
            
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-muted fw-semibold">Kelas</th>
                            <th class="py-3 text-muted fw-semibold">Jumlah Pembayaran</th>
                            <th class="py-3 text-muted fw-semibold">Total Nominal</th>
                            <th class="py-3 text-muted fw-semibold">Rata-rata per Siswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ringkasanKelas as $kelas)
                        <tr>
                            <td class="px-4 align-middle">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                    {{ $kelas['nama_kelas'] }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-secondary bg-opacity-10 text-dark">
                                    {{ $kelas['jumlah'] }} transaksi
                                </span>
                            </td>
                            <td class="align-middle fw-semibold text-success">
                                Rp {{ number_format($kelas['total'], 0, ',', '.') }}
                            </td>
                            <td class="align-middle text-muted">
                                Rp {{ number_format($kelas['jumlah'] > 0 ? $kelas['total'] / $kelas['jumlah'] : 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox me-2"></i> Tidak ada data
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }
    
    .nav-pills .nav-link {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .nav-pills .nav-link:hover {
        background-color: rgba(13, 110, 253, 0.1);
    }
    
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .table tbody tr {
        transition: background-color 0.2s;
    }
    
    .table tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .form-select, .form-control {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s;
    }
    
    .form-select:focus, .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }
    
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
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

    @media print {
        .sidebar, .nav-pills, .card-header button, .btn, body > nav {
            display: none !important;
        }
        
        .card {
            border: 1px solid #dee2e6 !important;
            box-shadow: none !important;
            page-break-inside: avoid;
        }
        
        .tab-content .tab-pane {
            display: block !important;
            opacity: 1 !important;
        }
        
        body {
            font-size: 11pt;
            background: white !important;
        }
        
        .container-fluid {
            padding: 0 !important;
        }
        
        h1, h2, h3, h5 {
            color: black !important;
        }
        
        .table {
            font-size: 10pt;
        }
        
        .table th {
            background-color: #f8f9fa !important;
            color: black !important;
        }
        
        .badge {
            border: 1px solid currentColor;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    // Auto close alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
    
    // Print handling
    window.onbeforeprint = function() {
        const tabContents = document.querySelectorAll('.tab-pane');
        tabContents.forEach(content => {
            content.classList.add('show', 'active');
        });
    };
    
    window.onafterprint = function() {
        const tabContents = document.querySelectorAll('.tab-pane');
        tabContents.forEach(content => {
            content.classList.remove('show', 'active');
        });
        document.querySelector('#pembayaran').classList.add('show', 'active');
    };
</script>
@endsection