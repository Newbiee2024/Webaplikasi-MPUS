@extends('layouts.admin')

@section('title', 'Histori Pemesanan Pulsa')

@section('header')
    <h1 class="h3 mb-2">
        <i class="fas fa-history text-primary me-2"></i>Histori Pemesanan Pulsa
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pemesanan.index') }}">Daftar Pemesanan</a></li>
            <li class="breadcrumb-item active">Histori</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
                    <i class="fas fa-clock fa-2x text-white"></i>
                </div>
                <h5 class="mb-1">Menunggu</h5>
                <h2 class="mb-0 text-warning">{{ $pemesanan->where('status', 'diajukan')->count() }}</h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <i class="fas fa-check-circle fa-2x text-white"></i>
                </div>
                <h5 class="mb-1">Disetujui</h5>
                <h2 class="mb-0 text-success">{{ $pemesanan->where('status', 'disetujui')->count() }}</h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);">
                    <i class="fas fa-times-circle fa-2x text-white"></i>
                </div>
                <h5 class="mb-1">Ditolak</h5>
                <h2 class="mb-0 text-danger">{{ $pemesanan->where('status', 'ditolak')->count() }}</h2>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.pemesanan.history') }}" class="row g-3">
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor surat / pemesan" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_from" class="form-control" placeholder="Dari Tanggal" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_to" class="form-control" placeholder="Sampai Tanggal" value="{{ request('date_to') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                    <a href="{{ route('admin.pemesanan.history') }}" class="btn btn-secondary">
                        <i class="fas fa-sync-alt me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Histori Pemesanan</h5>
            <span class="badge bg-info">Total: {{ $pemesanan->total() }}</span>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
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
                                
                                @if($item->status == 'ditolak' && $item->alasan_penolakan)
                                <button type="button" 
                                        class="btn btn-sm btn-danger" 
                                        title="Lihat Alasan"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#alasanModal{{ $item->id }}">
                                    <i class="fas fa-comment"></i>
                                </button>
                                
                                <!-- Modal Alasan -->
                                <div class="modal fade" id="alasanModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Alasan Penolakan</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>{{ $item->alasan_penolakan }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($item->status == 'disetujui' && $item->rekanan_nama)
                                <button type="button" 
                                        class="btn btn-sm btn-success" 
                                        title="Lihat Rekanan"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#rekananModal{{ $item->id }}">
                                    <i class="fas fa-building"></i>
                                </button>
                                
                                <!-- Modal Rekanan -->
                                <div class="modal fade" id="rekananModal{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">Informasi Rekanan</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Nama:</strong> {{ $item->rekanan_nama }}</p>
                                                <p><strong>Alamat:</strong> {{ $item->rekanan_alamat }}</p>
                                                <p><strong>Penanggung Jawab:</strong> {{ $item->rekanan_penanggung_jawab }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>Tidak ada histori pemesanan</p>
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
    }
    
    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }
    
    .badge {
        padding: 5px 10px;
        font-weight: 500;
    }
</style>
@endpush