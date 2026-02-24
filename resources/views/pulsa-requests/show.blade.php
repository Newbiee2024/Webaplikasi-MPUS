<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan Pulsa - MPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container-main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .detail-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .detail-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .info-box {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .btn-custom {
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        /* Status badge colors */
        .bg-warning { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); color: #212529; }
        .bg-success { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; }
        .bg-danger { background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); color: white; }
        .bg-secondary { background: linear-gradient(135deg, #6c757d 0%, #495057 100%); color: white; }
        .bg-info { background: linear-gradient(135deg, #17a2b8 0%, #0dcaf0 100%); color: white; }
        .bg-primary { background: linear-gradient(135deg, #007bff 0%, #6610f2 100%); color: white; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">
                <i class="fas fa-mobile-alt me-2"></i>MPUS
            </a>
            <div class="navbar-nav ms-auto">
                <a href="{{ route('pulsa-requests.index') }}" class="nav-link">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </nav>

    <div class="container-main">
        <!-- Detail Card -->
        <div class="detail-card">
            <div class="detail-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="text-primary mb-2">
                            <i class="fas fa-file-alt me-2"></i>Detail Pengajuan Pulsa
                        </h1>
                        <p class="text-muted">ID: #{{ $pulsaRequest->id }}</p> <!-- Ubah dari $request -->
                    </div>
                    <div class="col-md-4 text-end">
                       @php
    $statusColors = [
        'draft' => 'secondary',
        'diajukan' => 'warning',
        'pending' => 'warning',
        'diproses' => 'info',
        'disetujui' => 'success',
        'approved' => 'success',
        'ditolak' => 'danger',
        'rejected' => 'danger',
        'selesai' => 'primary'
    ];
    $statusText = [
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',    // Ubah dari 'Pending'
        'pending' => 'Diajukan',      // Ubah dari 'Pending'
        'diproses' => 'Diproses',
        'disetujui' => 'Disetujui',
        'approved' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'rejected' => 'Ditolak',
        'selesai' => 'Selesai'
    ];
@endphp
<span class="status-badge bg-{{ $statusColors[$pulsaRequest->status] ?? 'secondary' }}">
    {{ $statusText[$pulsaRequest->status] ?? ucfirst($pulsaRequest->status) }}
</span>
                        <p class="text-muted mt-2 mb-0">
                            <i class="fas fa-calendar me-1"></i>
                            {{ $pulsaRequest->created_at->format('d/m/Y H:i') }} <!-- Ubah dari $request -->
                        </p>
                    </div>
                </div>
            </div>

            <!-- Informasi Pengajuan -->
            <div class="row">
                <div class="col-md-6">
                    <h4 class="mb-4">
                        <i class="fas fa-info-circle me-2 text-primary"></i>Informasi Pengajuan
                    </h4>
                    
                    <div class="info-box">
                        <small class="text-muted d-block">Judul Pengajuan</small>
                        <strong>{{ $pulsaRequest->judul_pengajuan ?? 'Tidak ada' }}</strong> <!-- Ubah dari $request -->
                    </div>
                    
                    <div class="info-box">
                        <small class="text-muted d-block">Nomor Surat Permintaan</small>
                        <strong>{{ $pulsaRequest->nomor_surat_permintaan ?? 'Tidak ada' }}</strong> <!-- Ubah dari $request -->
                    </div>
                    
                    <div class="info-box">
                        <small class="text-muted d-block">Program</small>
                        <strong>{{ $pulsaRequest->program->uraian_program ?? 'Tidak ada' }}</strong> <!-- Ubah dari $request -->
                    </div>
                    
                    <div class="info-box">
                        <small class="text-muted d-block">Kegiatan</small>
                        <strong>{{ $pulsaRequest->kegiatan->uraian_kegiatan ?? 'Tidak ada' }}</strong> <!-- Ubah dari $request -->
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h4 class="mb-4">
                        <i class="fas fa-calculator me-2 text-primary"></i>Detail Anggaran
                    </h4>
                    
                    <div class="info-box">
                        <small class="text-muted d-block">Jumlah Nomor</small>
                        <strong>{{ $pulsaRequest->jumlah_nomor ?? 0 }}</strong> <!-- Ubah dari $request -->
                    </div>
                    
                    <div class="info-box">
                        <small class="text-muted d-block">Nilai per Nomor</small>
                        <strong>Rp {{ number_format($pulsaRequest->nilai_per_nomor ?? 0, 0, ',', '.') }}</strong> <!-- Ubah dari $request -->
                    </div>
                    
                    <div class="info-box bg-primary text-white">
                        <small class="text-light d-block">Total Nilai</small>
                        <strong>Rp {{ number_format($pulsaRequest->total_nilai ?? 0, 0, ',', '.') }}</strong> <!-- Ubah dari $request -->
                    </div>
                    
                    <div class="info-box">
                        <small class="text-muted d-block">Diajukan Oleh</small>
                        <strong>{{ $pulsaRequest->user->name ?? 'Tidak ada' }}</strong> <!-- Ubah dari $request -->
                    </div>
                </div>
            </div>

            <!-- Output, Sub Output, Komponen, dll -->
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="info-box">
                        <small class="text-muted d-block">Output</small>
                        <strong>{{ $pulsaRequest->output->uraian_output ?? 'Tidak ada' }}</strong>
                    </div>
                    
                    @if($pulsaRequest->subOutput)
                    <div class="info-box">
                        <small class="text-muted d-block">Sub Output</small>
                        <strong>{{ $pulsaRequest->subOutput->uraian_sub_output ?? 'Tidak ada' }}</strong>
                    </div>
                    @endif
                </div>
                
                <div class="col-md-6">
                    <div class="info-box">
                        <small class="text-muted d-block">Komponen</small>
                        <strong>{{ $pulsaRequest->komponen->uraian_komponen ?? 'Tidak ada' }}</strong>
                    </div>
                    
                    @if($pulsaRequest->subKomponen)
                    <div class="info-box">
                        <small class="text-muted d-block">Sub Komponen</small>
                        <strong>{{ $pulsaRequest->subKomponen->uraian_sub_komponen ?? 'Tidak ada' }}</strong>
                    </div>
                    @endif
                    
                    @if($pulsaRequest->akun)
                    <div class="info-box">
                        <small class="text-muted d-block">Akun</small>
                        <strong>{{ $pulsaRequest->akun->uraian_akun ?? 'Tidak ada' }}</strong>
                    </div>
                    @endif
                    
                    @if($pulsaRequest->detil)
                    <div class="info-box">
                        <small class="text-muted d-block">Detil</small>
                        <strong>{{ $pulsaRequest->detil->uraian_detil ?? 'Tidak ada' }}</strong>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Dokumen Pendukung -->
            @if($pulsaRequest->dokumen_pendukung)
            <div class="mt-4">
                <h5>
                    <i class="fas fa-paperclip me-2 text-primary"></i>Dokumen Pendukung
                </h5>
                <div class="info-box">
                    <a href="{{ asset('storage/' . $pulsaRequest->dokumen_pendukung) }}" 
                       target="_blank" class="btn btn-outline-primary">
                        <i class="fas fa-download me-2"></i>Download Dokumen
                    </a>
                </div>
            </div>
            @endif

            <!-- Tombol Aksi -->
<div class="mt-5 pt-4 border-top">
    <div class="d-flex justify-content-between">
        <a href="{{ route('pulsa-requests.index') }}" class="btn btn-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
        
        <div>
            <!-- TOMBOL EDIT & HAPUS: hanya untuk status DRAFT -->
            @if($pulsaRequest->status == 'draft' && Auth::id() == $pulsaRequest->user_id)
                <a href="{{ route('pulsa-requests.edit', $pulsaRequest->id) }}" 
                   class="btn btn-warning btn-custom me-2">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
                
                <form action="{{ route('pulsa-requests.destroy', $pulsaRequest->id) }}" 
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-custom me-2" 
                            onclick="return confirm('Hapus pengajuan ini?')">
                        <i class="fas fa-trash me-2"></i>Hapus
                    </button>
                </form>
            @endif
            
            <!-- Tombol DIAJUKAN: hanya untuk status DRAFT -->
            @if($pulsaRequest->status == 'draft' && Auth::id() == $pulsaRequest->user_id)
                <form action="{{ route('pulsa-requests.user.approve', $pulsaRequest->id) }}" 
                      method="POST" class="d-inline">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success btn-custom"
                            onclick="return confirm('Ajukan pengajuan ini? Setelah diajukan, Anda tidak bisa mengubahnya.')">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan
                    </button>
                </form>
            @endif

            <!-- Tambahkan setelah informasi dokumen pendukung -->
@if($pulsaRequest->status == 'ditolak' && $pulsaRequest->alasan_penolakan)
<div class="mt-4">
    <div class="alert alert-danger">
        <h5 class="alert-heading">
            <i class="fas fa-exclamation-triangle me-2"></i>Alasan Penolakan
        </h5>
        <p class="mb-0">{{ $pulsaRequest->alasan_penolakan }}</p>
        <hr>
        <p class="mb-0 small text-muted">
            <i class="fas fa-clock me-1"></i>
            {{ $pulsaRequest->updated_at->format('d/m/Y H:i') }}
        </p>
    </div>
</div>
@endif

@if($pulsaRequest->status == 'disetujui' && $pulsaRequest->rekanan_nama)
<div class="mt-4">
    <div class="alert alert-success">
        <h5 class="alert-heading">
            <i class="fas fa-check-circle me-2"></i>Informasi Persetujuan
        </h5>
        <p><strong>Rekanan:</strong> {{ $pulsaRequest->rekanan_nama }}</p>
        <p><strong>Alamat:</strong> {{ $pulsaRequest->rekanan_alamat }}</p>
        <p><strong>Penanggung Jawab:</strong> {{ $pulsaRequest->rekanan_penanggung_jawab }}</p>
    </div>
</div>
@endif
            


            <!-- TIDAK ADA TOMBOL LAIN untuk status selain draft -->
        </div>
    </div>
</div>

        <!-- Footer -->
        <div class="text-center mt-4">
            <h5 class="text-muted">
                <i class="fas fa-building me-2"></i>BADAN PUSAT STATISTIK KOTA SUKABUMI
            </h5>
            <small class="text-muted">
                Sistem Pemesanan Pulsa - MPUS © {{ date('Y') }}
            </small>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>