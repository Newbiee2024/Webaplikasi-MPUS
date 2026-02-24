@extends('layouts.admin')

@section('title', 'Daftar Pemesanan Pulsa')

@section('header')
    <h1 class="h3 mb-2">
        <i class="fas fa-shopping-cart text-primary me-2"></i>Daftar Pemesanan Pulsa
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pemesanan Baru</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards - HANYA MENUNGGU -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
                    <i class="fas fa-clock fa-2x text-white"></i>
                </div>
                <h5 class="mb-1">Menunggu</h5>
                <h2 class="mb-0 text-warning">{{ $pendingCount ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <!-- Filter dan Tombol History -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-9">
                    <form method="GET" action="{{ route('admin.pemesanan.index') }}" class="row g-2">
                        <div class="col-md-3">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Menunggu</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nomor surat / pemesan" value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <div class="row g-1">
                                <div class="col-6">
                                    <input type="date" name="date_from" class="form-control form-control-sm" placeholder="Dari" value="{{ request('date_from') }}">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="date_to" class="form-control form-control-sm" placeholder="Sampai" value="{{ request('date_to') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-3">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <span class="badge bg-info">Total: {{ $pemesanan->total() }}</span>
                        <a href="{{ route('admin.pemesanan.history') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-history me-1"></i>History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nomor Permintaan</th>
                            <th>Nama Pemesan</th>
                            <th>Total Nilai</th>
                            <th>Status</th>
                            <th>Diproses Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pemesanan as $index => $item)
                        <tr>
                            <td>{{ $pemesanan->firstItem() + $index }}</td>
                            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $item->nomor_surat_permintaan }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total_nilai, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $statusClass = [
                                        'diajukan' => 'warning',
                                        'disetujui' => 'success',
                                        'ditolak' => 'danger'
                                    ][$item->status] ?? 'secondary';
                                    
                                    $statusText = [
                                        'diajukan' => 'Menunggu',
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak'
                                    ][$item->status] ?? ucfirst($item->status);
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td>{{ $item->updated_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.pemesanan.show', $item->id) }}" 
                                   class="btn btn-sm btn-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>Tidak ada data pemesanan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pemesanan->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .dashboard-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: transform 0.3s;
        max-width: 250px;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 25px rgba(0,0,0,0.12);
    }
    
    .card-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }
    
    .badge {
        padding: 5px 8px;
        font-weight: 500;
        font-size: 0.75rem;
    }
    
    .table th {
        background-color: #f8f9fc;
        font-weight: 600;
        color: #4e73df;
        font-size: 0.85rem;
    }
    
    .table td {
        font-size: 0.85rem;
    }
    
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .form-control-sm, .form-select-sm {
        font-size: 0.8rem;
    }
    
    .btn-outline-primary {
        border-color: #4e73df;
        color: #4e73df;
    }
    
    .btn-outline-primary:hover {
        background-color: #4e73df;
        color: white;
    }
</style>
@endpush