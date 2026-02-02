@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center pt-4 pb-3 mb-4">
        <div>
            <h1 class="h2 mb-1 fw-bold text-dark">
                <i class="bi bi-door-open-fill text-primary"></i> Data Kelas
            </h1>
            <p class="text-muted mb-0">Kelola data kelas dan ruangan</p>
        </div>
        <button type="button" class="btn btn-primary btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahKelasModal">
            <i class="bi bi-plus-circle me-2"></i> Tambah Kelas
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL KELAS</p>
                            <h2 class="mb-0 fw-bold">{{ $kelas->count() }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-door-open-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL SISWA</p>
                            <h2 class="mb-0 fw-bold">{{ $kelas->sum(function($k) { return $k->siswa->count(); }) }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">RATA-RATA SISWA</p>
                            <h2 class="mb-0 fw-bold">{{ $kelas->count() > 0 ? round($kelas->sum(function($k) { return $k->siswa->count(); }) / $kelas->count()) : 0 }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-list-ul text-primary"></i> Daftar Kelas
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted fw-semibold" style="width: 80px;">#</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Nama Kelas</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Jumlah Siswa</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Tanggal Ditambahkan</th>
                            <th class="py-3 border-0 text-muted fw-semibold text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelas as $item)
                        <tr class="table-row">
                            <td class="px-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-3 p-2 me-3">
                                        <i class="bi bi-door-closed text-primary fs-5"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold text-dark">{{ $item->nama_kelas }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                    <i class="bi bi-people me-1"></i> {{ $item->siswa->count() }} siswa
                                </span>
                            </td>
                            <td>
                                <span class="text-muted">
                                    <i class="bi bi-calendar-event me-1"></i> {{ $item->created_at->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning shadow-sm me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editKelasModal{{ $item->id }}"
                                        title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm" 
                                            onclick="return confirm('Yakin ingin menghapus kelas {{ $item->nama_kelas }}?')"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editKelasModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg">
                                    <form action="{{ route('kelas.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">
                                                <i class="bi bi-pencil-square text-warning me-2"></i> Edit Kelas
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body px-4 py-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="bi bi-door-open me-1"></i> Nama Kelas
                                                </label>
                                                <input type="text" class="form-control form-control-lg" name="nama_kelas" 
                                                       value="{{ $item->nama_kelas }}" required>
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
                                <p class="text-muted mb-0">Belum ada data kelas</p>
                                <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#tambahKelasModal">
                                    <i class="bi bi-plus-circle me-2"></i> Tambah Kelas Pertama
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
<div class="modal fade" id="tambahKelasModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle text-primary me-2"></i> Tambah Kelas Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-door-open me-1"></i> Nama Kelas
                        </label>
                        <input type="text" class="form-control form-control-lg" name="nama_kelas" 
                               placeholder="Contoh: 10 Rpl, 11 Rpl, 12 Rpl" required>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1"></i> Masukkan nama kelas dengan jelas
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
    /* Stats Cards */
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
        transform: scale(1.01);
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
    .form-control {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
        padding: 0.6rem 1rem;
    }
    
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }
    
    .form-control-lg {
        padding: 0.8rem 1.2rem;
        font-size: 1rem;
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
        const stats = document.querySelectorAll('.card h2');
        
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

    // Add animation when modal is shown
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('show.bs.modal', function () {
            this.querySelector('.modal-content').style.animation = 'slideDown 0.3s ease';
        });
    });
</script>
@endsection