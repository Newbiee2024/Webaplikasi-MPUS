@extends('layouts.user')

@section('title', 'Dashboard User - MPUS')

@section('header')
    <h1 class="h3 mb-2">
        <i class="fas fa-tachometer-alt text-primary me-2"></i>Dashboard User
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
@endsection

@section('content')
    <!-- Statistics Cards - HAPUS CARD DRAFT -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-file-alt fa-2x text-white"></i>
                </div>
                <h5 class="mb-1">Total Pengajuan</h5>
                <h2 class="mb-0">{{ $totalRequests }}</h2>
            </div>
        </div>
        
        <!-- Bagian Statistics Cards label "Diajukan" -->
        <div class="col-md-3 mb-3">
    <div class="dashboard-card">
        <div class="card-icon" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
            <i class="fas fa-clock fa-2x text-white"></i>
        </div>
        <h5 class="mb-1">Diajukan</h5>  <!-- Ubah dari "Pending" -->
        <h2 class="mb-0 text-warning">{{ $pendingCount }}</h2>  <!-- Variabel tetap $pendingCount -->
    </div>
</div>
        
        <div class="col-md-3 mb-3">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <i class="fas fa-check-circle fa-2x text-white"></i>
                </div>
                <h5 class="mb-1">Disetujui</h5>
                <h2 class="mb-0 text-success">{{ $approvedCount }}</h2>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);">
                    <i class="fas fa-times-circle fa-2x text-white"></i>
                </div>
                <h5 class="mb-1">Ditolak</h5>
                <h2 class="mb-0 text-danger">{{ $rejectedCount }}</h2>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <h5 class="mb-3">
                    <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                </h5>
                <div class="d-flex gap-3">
                    <a href="{{ route('pulsa-requests.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i> Buat Pengajuan Baru
                    </a>
                    <a href="{{ route('pulsa-requests.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i> Lihat Semua Pengajuan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Requests Table -->
    <div class="table-container">
        <h5 class="mb-4">
            <i class="fas fa-history me-2"></i>Pengajuan Terbaru
        </h5>
        
        @if($requests->count() > 0)
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Pengajuan</th>
                    <th>Nomor Surat</th>
                    <th>Kuantitas</th>
                    <th>Total Nilai</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests->take(5) as $request)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $request->judul_pengajuan }}</td>
                    <td>{{ $request->nomor_surat_permintaan }}</td>
                    <td>{{ $request->jumlah_nomor }}</td>
                    <td>Rp {{ number_format($request->total_nilai, 0, ',', '.') }}</td>
                    <td>
    @php
        $statusColors = [
            'draft' => 'secondary',
            'diajukan' => 'warning',     // Perhatikan: 'diajukan' bukan 'pending'
            'pending' => 'warning',       // Tetap ada untuk backward compatibility
            'diproses' => 'info',
            'disetujui' => 'success',
            'approved' => 'success',
            'ditolak' => 'danger',
            'rejected' => 'danger',
            'selesai' => 'primary'
        ];
        
        $statusText = [
            'draft' => 'Draft',
            'diajukan' => 'Diajukan',     // Ubah dari 'Pending' menjadi 'Diajukan'
            'pending' => 'Diajukan',       // Ubah juga untuk pending
            'diproses' => 'Diproses',
            'disetujui' => 'Disetujui',
            'approved' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'rejected' => 'Ditolak',
            'selesai' => 'Selesai'
        ];
        
        $colorClass = $statusColors[$request->status] ?? 'secondary';
        $displayText = $statusText[$request->status] ?? ucfirst($request->status);
    @endphp
    <span class="status-badge bg-{{ $colorClass }}">
        {{ $displayText }}
    </span>
</td>
                    <td>{{ $request->created_at->format('d/m/Y') }}</td>
                    <td>
    <div class="btn-group" role="group" style="gap: 3px;">
        <a href="{{ route('pulsa-requests.show', $request->id) }}" 
           class="btn btn-sm btn-info" title="Lihat Detail">
            <i class="fas fa-eye"></i>
        </a>
        
        <!-- TOMBOL EDIT & HAPUS: hanya untuk status DRAFT -->
        @if($request->status == 'draft')
            <a href="{{ route('pulsa-requests.edit', $request->id) }}" 
               class="btn btn-sm btn-warning" title="Edit">
                <i class="fas fa-edit"></i>
            </a>
            
            <form action="{{ route('pulsa-requests.destroy', $request->id) }}" 
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('Hapus pengajuan ini?')"
                        class="btn btn-sm btn-danger" title="Hapus">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        @endif
        
        <!-- Tombol DIAJUKAN: hanya untuk status DRAFT dan untuk pemilik -->
        @if(Auth::id() == $request->user_id && $request->status == 'draft')
            <form action="{{ route('pulsa-requests.user.approve', $request->id) }}" 
                  method="POST" class="d-inline">
                @csrf
                @method('PUT')
                <button type="submit" 
                        onclick="return confirm('Ajukan pengajuan ini? Setelah diajukan, Anda tidak bisa mengubahnya.')"
                        class="btn btn-sm btn-success" title="Ajukan">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        @endif
    </div>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($requests->count() > 5)
        <div class="text-center mt-3">
            <a href="{{ route('pulsa-requests.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-right me-2"></i>Lihat Semua Pengajuan
            </a>
        </div>
        @endif
        
        @else
        <div class="text-center py-4">
            <div class="text-muted mb-3">
                <i class="fas fa-inbox fa-3x"></i>
                <p class="mt-2">Belum ada pengajuan</p>
            </div>
            <a href="{{ route('pulsa-requests.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i>Buat Pengajuan Pertama
            </a>
        </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .btn-group .btn {
        margin-right: 2px;
    }
    .btn-group .btn:last-child {
        margin-right: 0;
    }
    
    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        color: white;
        min-width: 80px;
        text-align: center;
    }
    
    .bg-success { 
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%); 
    }
    .bg-warning { 
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); 
        color: #212529;
    }
    .bg-danger { 
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); 
    }
</style>
@endpush