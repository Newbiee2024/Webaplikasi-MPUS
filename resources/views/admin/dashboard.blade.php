@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Statistik Cards -->
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Total Pengguna</h6>
                            <h2 class="mb-0">{{ $totalUsers ?? 0 }}</h2>
                            <small class="opacity-75">Orang</small>
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Total PBJ</h6>
                            <h2 class="mb-0">{{ $totalPbj ?? 0 }}</h2>
                            <small class="opacity-75">Personil</small>
                        </div>
                        <i class="fas fa-user-tie fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Pemesanan</h6>
                            <h2 class="mb-0">0</h2>
                            <small class="opacity-75">Transaksi</small>
                        </div>
                        <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">Aktif</h6>
                            <h2 class="mb-0">{{ $activeUsers ?? 0 }}</h2>
                            <small class="opacity-75">Pengguna</small>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cover Halaman Utama -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-home me-2"></i>COVER HALAMAN UTAMA
                    </h4>
                </div>
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <h1 class="display-4 text-danger fw-bold mb-3">MPUS</h1>
                        <h3 class="text-primary mb-2">PEMESANAN PULSA</h3>
                        <h5 class="text-muted mb-4">COVER HALAMAN UTAMA</h5>
                    </div>
                    
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Selamat datang di Sistem Manajemen Pemesanan Pulsa (MPUS) BPS Kota Sukabumi
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Menu -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Daftar Rekanan
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-dark">
                                <i class="fas fa-user-tie text-success me-2"></i>Kelola Pengguna
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="{{ route('admin.pbj.index') }}" class="text-decoration-none text-dark">
                                <i class="fas fa-users-cog text-success me-2"></i>Daftar Rekanan 
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-warning text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-download me-2"></i>Download
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="{{ route('admin.templates.index') }}" class="text-decoration-none text-dark" target="_blank">
                                <i class="fas fa-file-excel text-warning me-2"></i>Laporan Excel
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="{{ route('admin.templates.index') }}" class="text-decoration-none text-dark" target="_blank">
                                <i class="fas fa-file-pdf text-warning me-2"></i>Laporan PDF
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="{{ route('admin.templates.index') }}" class="text-decoration-none text-dark" target="_blank">
                                <i class="fas fa-print text-warning me-2"></i>Cetak Laporan
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Aktivitas Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Waktu</th>
                                    <th>Aktivitas</th>
                                    <th>Pengguna</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>{{ now()->format('d/m/Y H:i') }}</td>
                                    <td>Login ke sistem</td>
                                    <td>{{ Auth::user()->name ?? 'Admin' }}</td>
                                    <td><span class="badge bg-success">Sukses</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto refresh dashboard setiap 5 menit
    setInterval(function() {
        // location.reload();
    }, 300000);
</script>
@endpush