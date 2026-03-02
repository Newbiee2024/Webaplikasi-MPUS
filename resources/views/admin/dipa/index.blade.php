@extends('layouts.admin')

@section('title', 'Daftar Rekanan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">
                <i class="fas fa-handshake me-2"></i>Daftar Rekanan
            </h3>
            <a href="{{ route('admin.dipa.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Tambah Rekanan
            </a>
        </div>
        <div class="card-body">
            
            <!-- NOTIFIKASI SUCCESS -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- NOTIFIKASI ERROR -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- FORM PENCARIAN -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('admin.dipa.index') }}" method="GET" class="d-flex gap-2">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari produk, perusahaan, rekanan..." 
                                   value="{{ request('search') }}">
                            <button class="btn btn-outline-primary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            @if(request('search'))
                                <a href="{{ route('admin.dipa.index') }}" class="btn btn-outline-danger">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABEL DATA REKANAN -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center" style="width: 5%">No</th>
                            <th style="width: 10%">PRODUK</th>
                            <th style="width: 10%">NAMA PERUSAHAAN</th>
                            <th style="width: 10%">NAMA REKANAN</th>
                            <th style="width: 10%">JABATAN</th>
                            <th style="width: 20%">ALAMAT</th>
                            <th style="width: 10%">PENANGGUNG JAWAB</th>
                            <th class="text-center" style="width: 10%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $counter = ($dipas->currentPage() - 1) * $dipas->perPage() + 1;
                        @endphp
                        
                        @forelse($dipas as $dipa)
                            <tr>
                                <td class="text-center">{{ $counter++ }}</td>
                                <td>{{ $dipa->produk ?? '-' }}</td>
                                <td>{{ $dipa->nama_perusahaan ?? '-' }}</td>
                                <td>{{ $dipa->nama_rekanan ?? '-' }}</td>
                                <td>{{ $dipa->jabatan_penanggung_jawab ?? '-' }}</td>
                                <td>{{ Str::limit($dipa->alamat, 50) ?? '-' }}</td>
                                <td>{{ $dipa->penanggung_jawab ?? '-' }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.dipa.edit', $dipa->id) }}" 
                                           class="btn btn-info" 
                                           title="Edit Data"
                                           data-bs-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-danger" 
                                                onclick="confirmDelete({{ $dipa->id }})" 
                                                title="Hapus Data"
                                                data-bs-toggle="tooltip">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-handshake fa-3x mb-3"></i>
                                        <h5>Tidak ada data rekanan</h5>
                                        @if(request('search'))
                                            <p class="mb-2">Pencarian "{{ request('search') }}" tidak ditemukan</p>
                                            <a href="{{ route('admin.dipa.index') }}" class="btn btn-secondary btn-sm">
                                                <i class="fas fa-arrow-left me-1"></i>Kembali
                                            </a>
                                        @else
                                            <p class="mb-2">Belum ada data rekanan yang ditambahkan</p>
                                            <a href="{{ route('admin.dipa.create') }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-plus me-1"></i>Tambah Rekanan
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- INFORMASI PAGINATION -->
            @if($dipas->total() > 0)
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Menampilkan 
                        {{ $dipas->firstItem() }} - 
                        {{ $dipas->lastItem() }} 
                        dari total 
                        <strong>{{ $dipas->total() }}</strong> data rekanan
                    </div>
                    <div>
                        {{ $dipas->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data rekanan ini?</p>
                <p class="text-danger mb-0"><small>Data yang sudah dihapus tidak dapat dikembalikan.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table > thead > tr > th {
        vertical-align: middle;
        text-align: center;
        background-color: #4e73df;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .table > tbody > tr > td {
        vertical-align: middle;
    }
    
    .btn-group .btn {
        margin: 0 2px;
        border-radius: 4px !important;
    }
    
    .btn-info {
        background-color: #36b9cc;
        border-color: #36b9cc;
        color: white;
    }
    
    .btn-info:hover {
        background-color: #2c9faf;
        border-color: #2c9faf;
        color: white;
    }
    
    .btn-danger {
        background-color: #e74a3b;
        border-color: #e74a3b;
    }
    
    .btn-danger:hover {
        background-color: #be2617;
        border-color: #be2617;
    }
    
    .pagination {
        margin-bottom: 0;
    }
    
    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .alert {
        border-left: 4px solid;
    }
    
    .alert-success {
        border-left-color: #1cc88a;
    }
    
    .alert-danger {
        border-left-color: #e74a3b;
    }
    
    /* Tooltip customization */
    .tooltip {
        font-size: 0.8rem;
    }
    
    /* Responsive table */
    @media (max-width: 768px) {
        .table-responsive {
            border: 0;
        }
        
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .btn-group .btn {
            width: 100%;
            margin: 0;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Inisialisasi tooltip
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    // Fungsi konfirmasi delete dengan modal
    function confirmDelete(id) {
        var form = document.getElementById('deleteForm');
        form.action = '/admin/dipa/' + id;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Auto hide alert setelah 5 detik
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endpush