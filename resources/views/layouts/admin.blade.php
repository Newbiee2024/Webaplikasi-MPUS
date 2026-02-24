<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - MPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            position: fixed;
            width: 250px;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background-color: #3498db;
            color: white;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            padding: 15px 20px;
            color: #3498db;
            text-align: center;
        }
        .card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: white;
            padding: 15px 0;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .sidebar-logo {
            text-align: center;
            padding: 20px 10px;
            border-bottom: 1px solid #34495e;
            margin-bottom: 20px;
        }
        .sidebar-logo h4 {
            color: #3498db;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .sidebar-logo p {
            color: #bdc3c7;
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        .nav-item .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }
        .nav-submenu {
            background: rgba(0,0,0,0.1);
            border-radius: 5px;
            margin: 5px 0;
        }
        .nav-submenu .nav-link {
            padding: 8px 20px 8px 40px;
            font-size: 0.9rem;
        }
        .nav-submenu .nav-link.active {
            background-color: #2980b9;
        }
        .nav-subsubmenu {
            background: rgba(0,0,0,0.05);
            border-radius: 3px;
            margin: 3px 0;
        }
        .nav-subsubmenu .nav-link {
            padding: 6px 20px 6px 60px;
            font-size: 0.85rem;
        }
        
        /* Logo BPS di sidebar */
        .bps-sidebar-logo {
            margin-top: auto; /* Push ke bawah */
            padding: 20px;
            text-align: center;
            border-top: 1px solid #34495e;
        }
        
        .bps-sidebar-logo img {
            width: 100px;
            height: auto;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }
        
        .bps-sidebar-logo img:hover {
            opacity: 1;
        }
        
        .bps-sidebar-logo .logo-text {
            color: #bdc3c7;
            font-size: 0.8rem;
            margin-top: 5px;
        }
        
        /* Navigasi menu container */
        .sidebar-nav-container {
            flex: 1;
            overflow-y: auto;
        }
        
        /* FIX: Warna teks tabel menjadi hitam */
        .main-content .table {
            color: #212529 !important;
        }
        
        .main-content .table td,
        .main-content .table th {
            color: #212529 !important;
        }
        
        /* FIX: Warna khusus untuk kolom Role (kolom ke-6) */
        .main-content .table tbody tr td:nth-child(6) {
            color: #212529 !important;
            font-weight: 500;
        }
        
        /* Styling untuk badge Role seperti pada gambar */
        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-role-admin {
            background-color: #dc3545 !important;
            color: white !important;
            border: 1px solid #c82333;
        }
        
        .badge-role-user {
            background-color: #6c757d !important;
            color: white !important;
            border: 1px solid #545b62;
        }
        
        /* Style untuk tombol kunci (🔒) */
        .btn-lock {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
            padding: 4px 10px;
            border-radius: 4px;
        }
        
        .btn-lock:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
        
        /* Scrollbar styling untuk sidebar */
        .sidebar-nav-container::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-nav-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-nav-container::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }
        
        .sidebar-nav-container::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <h4><i class="fas fa-mobile-alt"></i> MPUS</h4>
            <p>PEMESANAN PULSA</p>
        </div>
        
        <div class="sidebar-nav-container">
            <ul class="nav flex-column">
                <!-- Dashboard Menu -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                
                <!-- ✅ KELOLA PENGGUNA (HANYA DATA PENGGUNA SISTEM) -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" 
                       href="{{ route('admin.users.index') }}">
                        <i class="fas fa-user-tie"></i> Kelola Pengguna
                    </a>
                </li>
                
                
                <!-- ✅ KELOLA PBJ (BERDIRI SENDIRI - TERPISAH) -->
<li class="nav-item">
    <a class="nav-link {{ request()->is('admin/pbj*') ? 'active' : '' }}" 
       href="/admin/pbj">  {{-- ✅ GANTI INI --}}
        <i class="fas fa-users-cog"></i> Daftar Rekanan
    </a>
</li>
                
                <!-- ✅ KELOLA DIPA (BERDIRI SENDIRI - TERPISAH) -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/dipa*') ? 'active' : '' }}" 
                       href="{{ route('admin.dipa.index') }}">
                        <i class="fas fa-file-contract"></i> DIPA & PBJ
                    </a>
                </li>
                
                <!-- Master Anggaran Menu -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/master-anggaran*') ? 'active' : '' }}" 
                       data-bs-toggle="collapse" href="#collapseAnggaran">
                        <i class="fas fa-file-invoice-dollar"></i> Master Anggaran
                        <i class="fas fa-chevron-down float-end mt-1"></i>
                    </a>
                    <div class="collapse {{ request()->is('admin/master-anggaran*') ? 'show' : '' }}" id="collapseAnggaran">
                        <div class="nav-submenu">
                            <!-- Program -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/program*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.program.index') }}">
                                <i class="fas fa-list-ol"></i> Program
                            </a>
                            <!-- Kegiatan -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/kegiatan*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.kegiatan.index') }}">
                                <i class="fas fa-tasks"></i> Kegiatan
                            </a>
                            <!-- Output -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/output*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.output.index') }}">
                                <i class="fas fa-chart-line"></i> Output
                            </a>
                            <!-- Sub Output -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/sub-output*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.sub-output.index') }}">
                                <i class="fas fa-chart-bar"></i> Sub Output
                            </a>
                            <!-- Komponen -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/komponen*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.komponen.index') }}">
                                <i class="fas fa-cubes"></i> Komponen
                            </a>
                            <!-- Sub Komponen -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/sub-komponen*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.sub-komponen.index') }}">
                                <i class="fas fa-cube"></i> Sub Komponen
                            </a>
                            <!-- Akun -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/akun*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.akun.index') }}">
                                <i class="fas fa-coins"></i> Akun
                            </a>
                            <!-- Detil -->
                            <a class="nav-link {{ request()->is('admin/master-anggaran/detil*') ? 'active' : '' }}" 
                               href="{{ route('admin.master-anggaran.detil.index') }}">
                                <i class="fas fa-list-alt"></i> Detil
                            </a>
                        </div>
                    </div>
                </li>
                
                <!-- TEMPLATE MENU - TAMBAHKAN DI SINI -->
<li class="nav-item">
    <a class="nav-link {{ request()->is('admin/templates*') ? 'active' : '' }}" 
       href="{{ route('admin.templates.index') }}">
        <i class="fas fa-file-excel"></i> Template
    </a>
</li>

<!-- Menu Daftar Pemesanan -->
<li class="nav-item {{ request()->routeIs('admin.pemesanan.index') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('admin.pemesanan.index') }}">
        <i class="fas fa-shopping-cart"></i>
        <span>Pemesanan Baru</span>
        @php
            $pendingCount = App\Models\PulsaRequest::where('status', 'diajukan')->count();
        @endphp
        @if($pendingCount > 0)
            <span class="badge bg-warning ms-auto">{{ $pendingCount }}</span>
        @endif
    </a>
</li>

                <!-- Download Menu -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/download*') ? 'active' : '' }}" 
                       href="{{ route('admin.download.index') }}">
                        <i class="fas fa-download"></i> Download
                    </a>
                </li>
            </ul>
        </div>
        
        <!-- Logo BPS di bagian bawah sidebar -->
        <div class="bps-sidebar-logo">
            <img src="{{ asset('images/logo-bps.png') }}" 
                 alt="Logo BPS" 
                 class="img-fluid">
            <div class="logo-text">BPS Kota Sukabumi</div>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">@yield('page-title', 'Dashboard')</h4>
                        @hasSection('breadcrumb')
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        @endif
                    </div>
                    <div class="col-auto">
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-2"></i> {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Active menu handling
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            // Mark active links
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
            
            // Auto-open collapse if child is active
            const collapseElements = document.querySelectorAll('.collapse');
            collapseElements.forEach(collapse => {
                const hasActiveChild = collapse.querySelector('.nav-link.active');
                if (hasActiveChild) {
                    collapse.classList.add('show');
                    // Find parent collapse and show it too
                    const parentCollapse = collapse.closest('.collapse');
                    if (parentCollapse) {
                        parentCollapse.classList.add('show');
                    }
                }
            });
            
            // Force warna hitam untuk kolom Role dengan JavaScript (fallback)
            const roleCells = document.querySelectorAll('.main-content .table tbody tr td:nth-child(6)');
            roleCells.forEach(cell => {
                cell.style.color = '#212529';
                cell.style.setProperty('color', '#212529', 'important');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>