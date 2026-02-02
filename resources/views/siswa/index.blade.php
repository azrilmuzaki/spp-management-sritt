@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center pt-4 pb-3 mb-4">
        <div>
            <h1 class="h2 mb-1 fw-bold text-dark">
                <i class="bi bi-people-fill text-primary"></i> Data Siswa
            </h1>
            <p class="text-muted mb-0">Kelola data siswa dan informasi akademik</p>
        </div>
        <button type="button" class="btn btn-primary btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahSiswaModal">
            <i class="bi bi-plus-circle me-2"></i> Tambah Siswa
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">TOTAL SISWA</p>
                            <h2 class="mb-0 fw-bold">{{ $siswa->count() }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-people-fill"></i>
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
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">PROGRAM STUDI</p>
                            <h2 class="mb-0 fw-bold">{{ $prodi->count() }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 opacity-75 small fw-semibold">RATA-RATA / KELAS</p>
                            <h2 class="mb-0 fw-bold">{{ $kelas->count() > 0 ? round($siswa->count() / $kelas->count()) : 0 }}</h2>
                        </div>
                        <div class="stats-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-0 bg-light" id="searchInput" placeholder="Cari siswa...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select border-0 bg-light" id="filterKelas">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select border-0 bg-light" id="filterProdi">
                        <option value="">Semua Program Studi</option>
                        @foreach($prodi as $p)
                        <option value="{{ $p->nama_prodi }}">{{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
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
                    <i class="bi bi-list-ul text-primary"></i> Daftar Siswa
                </h5>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                    <span id="totalCount">{{ $siswa->count() }}</span> Siswa
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle" id="siswaTable">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted fw-semibold" style="width: 80px;">#</th>
                            <th class="py-3 border-0 text-muted fw-semibold">NIS</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Nama Siswa</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Kelas</th>
                            <th class="py-3 border-0 text-muted fw-semibold">Program Studi</th>
                            <th class="py-3 border-0 text-muted fw-semibold text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa as $item)
                        <tr class="table-row">
                            <td class="px-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2">
                                    <i class="bi bi-hash"></i> {{ $item->nis }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="bi bi-person-fill text-primary fs-5"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold text-dark d-block">{{ $item->nama }}</span>
                                        <small class="text-muted">
                                            <i class="bi bi-envelope me-1"></i> Siswa Aktif
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                    <i class="bi bi-door-open me-1"></i> {{ $item->kelas->nama_kelas }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                    <i class="bi bi-mortarboard me-1"></i> {{ $item->programStudi->nama_prodi }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning shadow-sm me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editSiswaModal{{ $item->id }}"
                                        title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('siswa.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm" 
                                            onclick="return confirm('Yakin ingin menghapus siswa {{ $item->nama }}?')"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editSiswaModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow-lg">
                                    <form action="{{ route('siswa.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold">
                                                <i class="bi bi-pencil-square text-warning me-2"></i> Edit Data Siswa
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body px-4 py-4">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bi bi-hash me-1"></i> NIS
                                                    </label>
                                                    <input type="text" class="form-control form-control-lg" name="nis" 
                                                           value="{{ $item->nis }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bi bi-person me-1"></i> Nama Lengkap
                                                    </label>
                                                    <input type="text" class="form-control form-control-lg" name="nama" 
                                                           value="{{ $item->nama }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bi bi-door-open me-1"></i> Kelas
                                                    </label>
                                                    <select class="form-select form-select-lg" name="kelas_id" required>
                                                        @foreach($kelas as $k)
                                                        <option value="{{ $k->id }}" 
                                                                {{ $item->kelas_id == $k->id ? 'selected' : '' }}>
                                                            {{ $k->nama_kelas }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">
                                                        <i class="bi bi-mortarboard me-1"></i> Program Studi
                                                    </label>
                                                    <select class="form-select form-select-lg" name="program_studi_id" required>
                                                        @foreach($prodi as $p)
                                                        <option value="{{ $p->id }}" 
                                                                {{ $item->program_studi_id == $p->id ? 'selected' : '' }}>
                                                            {{ $p->nama_prodi }}
                                                        </option>
                                                        @endforeach
                                                    </select>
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
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                                <p class="text-muted mb-0">Belum ada data siswa</p>
                                <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#tambahSiswaModal">
                                    <i class="bi bi-plus-circle me-2"></i> Tambah Siswa Pertama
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
<div class="modal fade" id="tambahSiswaModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle text-primary me-2"></i> Tambah Siswa Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-hash me-1"></i> NIS
                            </label>
                            <input type="text" class="form-control form-control-lg" name="nis" 
                                   placeholder="Masukkan NIS" required>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i> Nomor Induk Siswa
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-person me-1"></i> Nama Lengkap
                            </label>
                            <input type="text" class="form-control form-control-lg" name="nama" 
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-door-open me-1"></i> Kelas
                            </label>
                            <select class="form-select form-select-lg" name="kelas_id" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-mortarboard me-1"></i> Program Studi
                            </label>
                            <select class="form-select form-select-lg" name="program_studi_id" required>
                                <option value="">Pilih Program Studi</option>
                                @foreach($prodi as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                                @endforeach
                            </select>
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
    
    .form-control-lg, .form-select-lg {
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
    const filterKelas = document.getElementById('filterKelas');
    const filterProdi = document.getElementById('filterProdi');
    const table = document.getElementById('siswaTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const kelasFilter = filterKelas.value.toLowerCase();
        const prodiFilter = filterProdi.value.toLowerCase();
        let visibleCount = 0;

        for (let row of rows) {
            if (row.cells.length < 6) continue; // Skip empty state row
            
            const nis = row.cells[1].textContent.toLowerCase();
            const nama = row.cells[2].textContent.toLowerCase();
            const kelas = row.cells[3].textContent.toLowerCase();
            const prodi = row.cells[4].textContent.toLowerCase();

            const matchSearch = nis.includes(searchTerm) || nama.includes(searchTerm);
            const matchKelas = kelasFilter === '' || kelas.includes(kelasFilter);
            const matchProdi = prodiFilter === '' || prodi.includes(prodiFilter);

            if (matchSearch && matchKelas && matchProdi) {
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
    filterKelas.addEventListener('change', filterTable);
    filterProdi.addEventListener('change', filterTable);

    function resetFilters() {
        searchInput.value = '';
        filterKelas.value = '';
        filterProdi.value = '';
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