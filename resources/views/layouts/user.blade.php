<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MPUS - Sistem Pemesanan Pulsa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            filter: brightness(0) invert(1);
        }
        
        .logo-text {
            font-size: 0.85rem;
            opacity: 0.9;
            line-height: 1.3;
        }
        
        /* User Info & Logout */
        .user-info {
            padding: 15px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 15px;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 5px;
        }
        
        .user-role {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        .logout-btn {
            display: block;
            width: 100%;
            text-align: left;
            padding: 12px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            background: none;
            border: none;
            cursor: pointer;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 3px solid #ff6b6b;
        }
        
        .logout-btn i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Header */
        .page-header {
            margin-bottom: 30px;
        }
        
        /* Card Styles */
        .dashboard-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 25px;
            margin-bottom: 25px;
        }
        
        /* Table Container */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 20px;
            overflow-x: auto;
        }
        
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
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
                display: none;
            }
        }
    </style>
    @stack('styles')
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
        
        <!-- User Info -->
        <div class="user-info">
            <div class="user-name">
                <i class="fas fa-user me-2"></i>{{ Auth::user()->name }}
            </div>
            <div class="user-role">
                {{ ucfirst(Auth::user()->role) }}
                @if(Auth::user()->jabatan)
                • {{ Auth::user()->jabatan }}
                @endif
            </div>
        </div>
        
        <!-- Menu Sidebar -->
        <div class="sidebar-menu">
            @php
                $currentRoute = request()->route()->getName();
            @endphp
            
            <a href="{{ route('user.dashboard') }}" 
               class="menu-item {{ $currentRoute == 'user.dashboard' ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            
            <a href="{{ route('pulsa-requests.index') }}" 
               class="menu-item {{ $currentRoute == 'pulsa-requests.index' ? 'active' : '' }}">
                <i class="fas fa-list"></i> Daftar Pengajuan
            </a>
            
            <a href="{{ route('pulsa-requests.create') }}" 
               class="menu-item {{ $currentRoute == 'pulsa-requests.create' ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i> Input Pengajuan Pulsa
            </a>
            
            <div class="px-3 py-2 text-uppercase small opacity-75 mt-4 mb-2">Menu Lainnya</div>
            
            
            <a href="#" class="menu-item">
                <i class="fas fa-user-cog"></i> Profil
            </a>
        </div>
        
        <!-- Tombol Logout -->
        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
        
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
        <!-- Page Header -->
        <div class="page-header">
            @yield('header')
        </div>

        <!-- Main Content -->
        @yield('content')

        <!-- Footer -->
        <div class="footer">
            <h6 class="text-muted mb-2">
                <i class="fas fa-building me-2"></i>BADAN PUSAT STATISTIK KOTA SUKABUMI
            </h6>
            <small class="text-muted">
                Sistem Pemesanan Pulsa - MPUS © {{ date('Y') }}
            </small>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Konfirmasi sebelum logout
        document.querySelector('form[action="{{ route("logout") }}"]').addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin logout?')) {
                e.preventDefault();
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>