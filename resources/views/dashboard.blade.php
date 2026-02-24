<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - MPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            padding: 20px 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-menu {
            padding: 20px 0;
            flex: 1;
        }
        
        .sidebar-menu .menu-item {
            padding: 12px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 3px solid white;
        }
        
        .sidebar-menu .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 3px solid white;
        }
        
        .sidebar-menu .menu-item i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        
        /* Logo BPS Section */
        .sidebar-logo {
            padding: 15px 20px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }
        
        .bps-logo {
            max-width: 180px;
            height: auto;
            margin-bottom: 10px;
            filter: brightness(0) invert(1); /* Membuat logo putih */
        }
        
        .logo-text {
            font-size: 0.85rem;
            opacity: 0.9;
            line-height: 1.3;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: 280px;
            padding: 20px;
            min-height: 100vh;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        /* Content Cards */
        .content-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 20px;
        }
        
        .content-card h4 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        /* Table Styles */
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            padding: 15px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-logo {
                display: none; /* Sembunyikan logo di mobile */
            }
        }
        
        /* Custom Badge Styles */
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .badge-pending { background-color: #ffc107; color: #212529; }
        .badge-approved { background-color: #28a745; color: white; }
        .badge-rejected { background-color: #dc3545; color: white; }
        .badge-processed { background-color: #17a2b8; color: white; }
        .badge-draft { background-color: #6c757d; color: white; }
        .badge-diajukan { background-color: #007bff; color: white; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Header Sidebar -->
        <div class="sidebar-header">
            <h3 class="mb-1">
                <i class="fas fa-mobile-alt"></i> MPUS
            </h3>
            <p class="mb-0 small opacity-75">PEMESANAN PULSA</p>
        </div>
        
        <!-- Menu Sidebar -->
        <div class="sidebar-menu">
            <a href="{{ route('user.dashboard') }}" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            
            <a href="{{ route('pulsa-requests.create') }}" class="menu-item">
                <i class="fas fa-plus-circle"></i> Tambah Pengajuan Pulsa
            </a>
            
            <div class="px-3 py-2 text-uppercase small opacity-75 mt-4 mb-2">Menu Lainnya</div>
            
            <a href="#" class="menu-item">
                <i class="fas fa-chart-line"></i> Laporan
            </a>
            
            <a href="#" class="menu-item">
                <i class="fas fa-user-cog"></i> Profil
            </a>
        </div>
        
        <!-- Logo BPS di Kiri Bawah -->
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo-bps.png') }}" alt="Logo BPS" class="bps-logo">
            <div class="logo-text">
                <strong>BADAN PUSAT STATISTIK</strong><br>
                KOTA SUKABUMI
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h5 class="mb-0">Dashboard</h5>
            <div class="user-info">
                <span class="text-muted">
                    <i class="fas fa-user me-1"></i> {{ $user->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger ms-2">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- DAFTAR PENGAJUAN PEMBELIAN PULSA -->
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fas fa-list me-2"></i> DAFTAR PENGAJUAN PEMBELIAN PULSA
        </h4>
        <a href="{{ route('pulsa-requests.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Pengajuan Baru
        </a>
    </div>
    
    @if($pulsaRequests->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Belum ada pengajuan pulsa. 
            <a href="{{ route('pulsa-requests.create') }}" class="alert-link">Klik di sini</a> untuk membuat pengajuan baru.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="8%" class="text-center">No</th>  <!-- ← Ubah dari # menjadi No -->
                        <th width="20%">TANGGAL</th>
                        <th>URAIAN DETIL</th>
                        <th width="15%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pulsaRequests as $index => $request)
                    <tr>
                        <td class="text-center fw-bold">{{ $loop->iteration }}</td>  <!-- ← Gunakan $loop->iteration -->
                        <td>{{ $request->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $request->judul_pengajuan ?? 'Tanpa Judul' }}</div>
                            <div class="small text-muted mt-1">
                                <span class="me-3">
                                    <i class="fas fa-hashtag me-1"></i>No. Surat: {{ $request->nomor_surat_permintaan ?? '-' }}
                                </span>
                                <span>
                                    <i class="fas fa-phone me-1"></i>Kuantitas: {{ $request->jumlah_nomor ?? 0 }}  <!-- ← Ubah label -->
                                </span>
                            </div>
                            <div class="mt-2">
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'processed' => 'info',
                                        'draft' => 'secondary',
                                        'diajukan' => 'primary'
                                    ];
                                    $statusText = [
                                        'pending' => 'Menunggu',
                                        'approved' => 'Disetujui',
                                        'rejected' => 'Ditolak',
                                        'processed' => 'Diproses',
                                        'draft' => 'Draft',
                                        'diajukan' => 'Diajukan'
                                    ];
                                    $statusClasses = [
                                        'pending' => 'badge-status badge-pending',
                                        'approved' => 'badge-status badge-approved',
                                        'rejected' => 'badge-status badge-rejected',
                                        'processed' => 'badge-status badge-processed',
                                        'draft' => 'badge-status badge-draft',
                                        'diajukan' => 'badge-status badge-diajukan'
                                    ];
                                @endphp
                                <span class="{{ $statusClasses[$request->status] ?? 'badge-status badge-secondary' }}">
                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                    {{ $statusText[$request->status] ?? ucfirst($request->status) }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('pulsa-requests.show', $request->id) }}" 
                                   class="btn btn-outline-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($request->status === 'draft' || $request->status === 'pending')
                                <a href="{{ route('pulsa-requests.edit', $request->id) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pulsa-requests.destroy', $request->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus" onclick="return confirm('Hapus pengajuan ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

        <!-- Footer -->
        <div class="footer">
            <small class="text-muted">
                Sistem Pemesanan Pulsa - MPUS © {{ date('Y') }}
            </small>
            <div class="mt-3">
                <button class="btn btn-secondary btn-sm" onclick="window.history.back()">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Highlight menu aktif
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname;
            const menuItems = document.querySelectorAll('.menu-item');
            
            menuItems.forEach(item => {
                if (item.getAttribute('href') === currentPage || 
                    item.classList.contains('active')) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>