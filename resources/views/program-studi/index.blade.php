@extends('layouts.app')

@section('title', 'Data Program Studi')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center pt-4 pb-3 mb-4">
        <div>
            <h1 class="h2 mb-1 fw-bold text-dark">
                <i class="bi bi-mortarboard-fill text-primary"></i> Data Program Studi
            </h1>
            <p class="text-muted mb-0">Kelola program studi dan konsentrasi akademik</p>
        </div>
        <button type="button" class="btn btn-primary btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahProdiModal">
            <i class="bi bi-plus-circle me-2"></i> Tambah Program Studi
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL PROGRAM STUDI</p>
                            <h2 class="mb-0 fw-bold">{{ $programStudi->count() }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL SISWA</p>
                            <h2 class="mb-0 fw-bold">{{ $programStudi->sum(function($p) { return $p->siswa->count(); }) }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">RATA-RATA SISWA</p>
                            <h2 class="mb-0 fw-bold">{{ $programStudi->count() > 0 ? round($programStudi->sum(function($p) { return $p->siswa->count(); }) / $programStudi->count()) : 0 }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-bar-chart-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">PRODI TERBANYAK</p>
                            <h2 class="mb-0 fw-bold" style="font-size: 1.3rem;">
                                @php
                                    $maxProdi = $programStudi->sortByDesc(function($p) { return $p->siswa->count(); })->first();
                                @endphp
                                {{ $maxProdi ? $maxProdi->siswa->count() : 0 }}
                            </h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-0 bg-light" id="searchInput" placeholder="Cari program studi...">
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" onclick="resetSearch()">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-list-ul text-primary"></i> Daftar Program Studi
                </h5>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                    <span id="totalCount">{{ $programStudi->count() }}</span> Program Studi
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle" id="prodiTable">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted fw-semibold" style="width: 80px;">#</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Nama Program Studi</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Jumlah Siswa</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Tanggal Ditambahkan</th>
                            <th class="py-3 border-0 text-muted fw-semibold text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($programStudi as $item)
                        <tr class="table-row">
                            <td class="px-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-mortarboard-fill text-primary fs-5"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold text-dark d-block">{{ $item->nama_prodi }}</span>
                                        <small class="text-muted">
                                            <i class="bi bi-bookmark-fill me-1"></i> Program Studi Aktif
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                    <i class="bi bi-people-fill me-1"></i> {{ $item->siswa->count() }} Siswa
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="bi bi-calendar-plus me-1"></i> {{ $item->created_at->format('d/m/Y') }}
                                </small>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning shadow-sm me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editProdiModal{{ $item->id }}"
                                        title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('program-studi.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm" 
                                            onclick="return confirm('Yakin ingin menghapus program studi {{ $item->nama_prodi }}?')"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editProdiModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg">
                                    <form action="{{ route('program-studi.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">
                                                <i class="bi bi-pencil-square text-warning me-2"></i> Edit Program Studi
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body px-4 py-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="bi bi-mortarboard me-1"></i> Nama Program Studi
                                                </label>
                                                <input type="text" class="form-control form-control-lg" name="nama_prodi" 
                                                       value="{{ $item->nama_prodi }}" required>
                                                <div class="form-text">
                                                    <i class="bi bi-info-circle me-1"></i> Contoh: IPA, IPS, Bahasa, Teknik Informatika
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="bi bi-x-circle me-1"></i> Batal
                                            </button>
                                            <button type="submit" class="btn btn-warning">
                                                <i class="bi bi-check-circle me-1"></i> Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                                <p class="text-muted mb-0">Belum ada data program studi</p>
                                <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#tambahProdiModal">
                                    <i class="bi bi-plus-circle me-2"></i> Tambah Program Studi Pertama
                                </button>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tambah Modal -->
<div class="modal fade" id="tambahProdiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="{{ route('program-studi.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle text-primary me-2"></i> Tambah Program Studi Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-mortarboard me-1"></i> Nama Program Studi
                        </label>
                        <input type="text" class="form-control form-control-lg" name="nama_prodi" 
                               placeholder="Masukkan nama program studi" required>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i> Contoh: RPL, TKJ, DKV
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                </div>
            </form>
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
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .stats-icon {
        font-size: 2.5rem;
        opacity: 0.3;
    }

    /* Card Hover Effects */
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15) !important;
    }

    /* Button Add */
    .btn-add {
        padding: 0.6rem 1.5rem;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
    }

    /* Table Enhancements */
    .table-row {
        transition: all 0.2s ease;
    }
    
    .table-row:hover {
        background-color: rgba(102, 126, 234, 0.05);
        transform: scale(1.005);
    }

    /* Action Buttons */
    .btn-sm {
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    
    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(255, 193, 7, 0.4);
    }
    
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.4);
    }

    /* Modal Enhancements */
    .modal-content {
        border-radius: 16px;
    }
    
    .modal-header {
        padding: 1.5rem 1.5rem 1rem;
    }
    
    .modal-footer {
        padding: 1rem 1.5rem 1.5rem;
    }

    /* Form Elements */
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
        padding: 0.6rem 1rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }
    
    .form-control-lg {
        padding: 0.8rem 1.2rem;
        font-size: 1rem;
    }

    .input-group-text {
        border-radius: 8px 0 0 8px;
    }

    .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

    /* Badges */
    .badge {
        font-weight: 500;
        padding: 0.5rem 0.75rem;
    }
    
    .rounded-pill {
        border-radius: 50rem !important;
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
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        color: white;
    }
    
    .btn-warning:hover {
        background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
        color: white;
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        border: none;
    }
    
    .btn-danger:hover {
        background: linear-gradient(135deg, #fee140 0%, #fa709a 100%);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-icon {
            font-size: 2rem;
        }
        
        .btn-add {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    // Auto close alert setelah 5 detik
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Animate stats on load
    document.addEventListener('DOMContentLoaded', function() {
        const stats = document.querySelectorAll('.stat-card h2');
        
        stats.forEach(stat => {
            const number = parseInt(stat.textContent);
            if (isNaN(number)) return;
            
            let current = 0;
            const increment = number / 30;
            const timer = setInterval(() => {
                current += increment;
                if (current >= number) {
                    stat.textContent = number;
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(current);
                }
            }, 30);
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('prodiTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        let visibleCount = 0;

        for (let row of rows) {
            if (row.cells.length < 5) continue; // Skip empty state row
            
            const namaProdi = row.cells[1].textContent.toLowerCase();

            if (namaProdi.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        }

        // Update count
        document.getElementById('totalCount').textContent = visibleCount;
    }

    searchInput.addEventListener('keyup', filterTable);

    function resetSearch() {
        searchInput.value = '';
        filterTable();
    }

    // Add animation when modal is shown
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('show.bs.modal', function () {
            this.querySelector('.modal-content').style.animation = 'slideDown 0.3s ease';
        });
    });
</script>

<style>
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection