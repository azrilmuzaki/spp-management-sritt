@extends('layouts.app')

@section('title', 'Pembayaran SPP')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center pt-4 pb-3 mb-4">
        <div>
            <h1 class="h2 mb-1 fw-bold text-dark">
                <i class="bi bi-cash-stack text-primary"></i> Transaksi Pembayaran SPP
            </h1>
            <p class="text-muted mb-0">Catat dan kelola penerimaan SPP siswa secara real-time</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#tambahPembayaranModal">
                <i class="bi bi-plus-lg me-2"></i> Tambah Pembayaran
            </button>
        </div>
    </div>

    <div class="row mb-4 g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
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
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 opacity-75 fw-semibold">Total Nominal Terkumpul</p>
                            <h2 class="mb-0 fw-bold">Rp {{ number_format($pembayaran->sum('nominal'), 0, ',', '.') }}</h2>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-3 p-3">
                            <i class="bi bi-wallet2 display-6"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-list-ul text-primary"></i> Riwayat Pembayaran
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-muted fw-semibold">#</th>
                            <th class="py-3 text-muted fw-semibold">Siswa</th>
                            <th class="py-3 text-muted fw-semibold">Kelas</th>
                            <th class="py-3 text-muted fw-semibold">Periode</th>
                            <th class="py-3 text-muted fw-semibold">Tanggal Bayar</th>
                            <th class="py-3 text-muted fw-semibold">Nominal</th>
                            <th class="py-3 text-muted fw-semibold">Status</th>
                            <th class="py-3 text-muted fw-semibold text-center">Aksi</th>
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
                                    <div>
                                        <span class="fw-semibold d-block text-dark">{{ $item->siswa->nama }}</span>
                                        <small class="text-muted">{{ $item->siswa->nis }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1">
                                    {{ $item->siswa->kelas->nama_kelas }}
                                </span>
                            </td>
                            <td class="align-middle text-dark">
                                <i class="bi bi-calendar-event me-1 text-primary"></i>
                                {{ $item->nama_bulan }} {{ $item->tahun }}
                            </td>
                            <td class="align-middle text-muted">
                                {{ date('d M Y', strtotime($item->tanggal_bayar)) }}
                            </td>
                            <td class="align-middle fw-bold text-success">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>
                            <td class="align-middle">
                                <span class="badge rounded-pill bg-{{ $item->status == 'lunas' ? 'success' : 'danger' }}">
                                    <i class="bi bi-{{ $item->status == 'lunas' ? 'check-circle' : 'exclamation-circle' }} me-1"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="align-middle text-center">
                                <div class="btn-group shadow-sm">
                                    <button type="button" class="btn btn-sm btn-outline-warning" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editPembayaranModal{{ $item->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('pembayaran.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                <p>Belum ada riwayat pembayaran.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahPembayaranModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-lg me-2"></i>Tambah Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Siswa</label>
                        <select class="form-select" name="siswa_id" required>
                            <option value="">Pilih Siswa...</option>
                            @foreach($siswa as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }}) - {{ $s->kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bulan</label>
                            <select class="form-select" name="bulan" required>
                                @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun</label>
                            <input type="number" class="form-control" name="tahun" value="{{ date('Y') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nominal Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" class="form-control" name="nominal" placeholder="0" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="lunas">Lunas</option>
                                <option value="belum_lunas">Belum Lunas</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Bayar</label>
                            <input type="date" class="form-control" name="tanggal_bayar" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($pembayaran as $item)
<div class="modal fade" id="editPembayaranModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pembayaran.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Siswa</label>
                        <select class="form-select" name="siswa_id" required>
                            @foreach($siswa as $s)
                            <option value="{{ $s->id }}" {{ $item->siswa_id == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }} ({{ $s->nis }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bulan</label>
                            <select class="form-select" name="bulan" required>
                                @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ $item->bulan == $i ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun</label>
                            <input type="number" class="form-control" name="tahun" value="{{ $item->tahun }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nominal Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" class="form-control" name="nominal" value="{{ $item->nominal }}" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="lunas" {{ $item->status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="belum_lunas" {{ $item->status == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Bayar</label>
                            <input type="date" class="form-control" name="tanggal_bayar" value="{{ $item->tanggal_bayar }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning px-4 shadow-sm">Update Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<style>
    .card { transition: transform 0.2s, box-shadow 0.2s; border-radius: 12px; }
    .card:hover { transform: translateY(-3px); box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1) !important; }
    .btn { border-radius: 8px; font-weight: 500; transition: all 0.3s; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); }
    .table thead th { font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; }
    .form-select, .form-control { border-radius: 8px; border: 1px solid #e0e0e0; }
    .form-select:focus, .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.1); }
    .modal-content { border-radius: 15px; overflow: hidden; }
</style>
@endsection