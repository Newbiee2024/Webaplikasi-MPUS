@extends('layouts.admin')

@section('title', 'Detail Pemesanan Pulsa')

@section('header')
    <h1 class="h3 mb-2">
        <i class="fas fa-file-alt text-primary me-2"></i>Detail Pemesanan Pulsa
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pemesanan.index') }}">Daftar Pemesanan</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Kolom Kiri - Informasi Pemesanan -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Pemesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Judul Pengajuan</label>
                            <p class="fw-bold">{{ $pemesanan->judul_pengajuan }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Nomor Surat Permintaan</label>
                            <p class="fw-bold">{{ $pemesanan->nomor_surat_permintaan }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Nama Pemesan</label>
                            <p class="fw-bold">{{ $pemesanan->user->name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">NIP</label>
                            <p class="fw-bold">{{ $pemesanan->user->nip ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Jabatan</label>
                            <p class="fw-bold">{{ $pemesanan->user->jabatan ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Tanggal Pengajuan</label>
                            <p class="fw-bold">{{ $pemesanan->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Detail Anggaran</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Program</th>
                                <td>{{ $pemesanan->program->uraian_program ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kegiatan</th>
                                <td>{{ $pemesanan->kegiatan->uraian_kegiatan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Output</th>
                                <td>{{ $pemesanan->output->uraian_output ?? '-' }}</td>
                            </tr>
                            @if($pemesanan->subOutput)
                            <tr>
                                <th>Sub Output</th>
                                <td>{{ $pemesanan->subOutput->uraian_sub_output ?? '-' }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Komponen</th>
                                <td>{{ $pemesanan->komponen->uraian_komponen ?? '-' }}</td>
                            </tr>
                            @if($pemesanan->subKomponen)
                            <tr>
                                <th>Sub Komponen</th>
                                <td>{{ $pemesanan->subKomponen->uraian_sub_komponen ?? '-' }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Akun</th>
                                <td>{{ $pemesanan->akun->kode_akun ?? '-' }} - {{ $pemesanan->akun->uraian_akun ?? '-' }}</td>
                            </tr>
                            @if($pemesanan->detil)
                            <tr>
                                <th>Detil</th>
                                <td>{{ $pemesanan->detil->uraian_detil ?? '-' }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Kuantitas</th>
                                <td>{{ $pemesanan->jumlah_nomor }} nomor</td>
                            </tr>
                            <tr>
                                <th>Harga per Kuantitas</th>
                                <td>Rp {{ number_format($pemesanan->nilai_per_nomor, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="table-primary">
                                <th>TOTAL NILAI</th>
                                <td class="fw-bold">Rp {{ number_format($pemesanan->total_nilai, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>

                    {{-- HAPUS BAGIAN INI --}}
                    {{-- @if($pemesanan->dokumen_pendukung)
                    <hr>
                    <h6 class="fw-bold mb-3">Dokumen Pendukung</h6>
                    <a href="{{ asset('storage/' . $pemesanan->dokumen_pendukung) }}" 
                       target="_blank" class="btn btn-outline-primary">
                        <i class="fas fa-download me-2"></i>Download Dokumen
                    </a>
                    @endif --}}
                </div>
            </div>
        </div>

        <!-- Kolom Kanan - Aksi Admin -->
        <div class="col-md-4">
            @if($pemesanan->status == 'diajukan')
            <!-- Card untuk Penolakan -->
            <div class="card mb-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-times-circle me-2"></i>Tolak Pemesanan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pemesanan.reject', $pemesanan->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="alasan_penolakan" class="form-control" rows="4" 
                                      placeholder="Masukkan alasan penolakan..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100" 
                                onclick="return confirm('Yakin ingin menolak pemesanan ini?')">
                            <i class="fas fa-paper-plane me-2"></i>Kirim ke Pemesan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Card untuk Persetujuan -->
            <div class="card mb-4 border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Setujui Pemesanan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pemesanan.approve', $pemesanan->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih Rekanan <span class="text-danger">*</span></label>
                            <select name="rekanan_id" class="form-select" required>
                                <option value="">-- Pilih Rekanan --</option>
                                @foreach($rekanan as $r)
                                <option value="{{ $r->id }}">
                                    {{ $r->nama_perusahaan }} - {{ $r->produk }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </form>
                </div>
            </div>
            @endif

            @if($pemesanan->status == 'disetujui')
<!-- Card untuk Download Dokumen -->
<div class="card mb-4 border-primary">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-download me-2"></i>Download Dokumen</h5>
    </div>
    <div class="card-body">
        <div class="d-grid gap-2">
            <a href="{{ route('admin.pemesanan.download-surat-pdf-baru', $pemesanan->id) }}" 
               class="btn btn-outline-primary">
                <i class="fas fa-file-pdf me-2"></i>Download Surat Pesanan (PDF)
            </a>
            <a href="{{ route('admin.pemesanan.download-surat-word', $pemesanan->id) }}" 
               class="btn btn-outline-success">
                <i class="fas fa-file-word me-2"></i>Download Surat Pesanan (WORD)
            </a>
            
            @if($pemesanan->dokumen_pendukung)
            <a href="{{ route('admin.pemesanan.download-lampiran-dinamis', $pemesanan->id) }}" 
               class="btn btn-outline-info">
                <i class="fas fa-paperclip me-2"></i>Download Lampiran
            </a>
            @endif
        </div>
        
        <hr>
        
        <h6 class="fw-bold">Informasi Rekanan:</h6>
        <p class="mb-1"><strong>{{ $pemesanan->rekanan->nama_perusahaan ?? $pemesanan->rekanan_nama ?? '-' }}</strong></p>
        <p class="mb-1 small"><strong>Nama Rekanan: {{ $pemesanan->rekanan->nama_rekanan ?? $pemesanan->rekanan_penanggung_jawab ?? '-' }}</strong></p>
        <p class="mb-1 small">{{ $pemesanan->rekanan->alamat ?? $pemesanan->rekanan_alamat ?? '-' }}</p>
        <p class="mb-1 small"><strong>Penanggung Jawab: {{ $pemesanan->rekanan->penanggung_jawab ?? $pemesanan->rekanan_penanggung_jawab ?? '-' }}</strong></p>
    </div>
</div>
@endif

            @if($pemesanan->status == 'ditolak')
            <!-- Card Informasi Penolakan -->
            <div class="card mb-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Informasi Penolakan</h5>
                </div>
                <div class="card-body">
                    <label class="text-muted">Alasan Penolakan:</label>
                    <p class="fw-bold">{{ $pemesanan->alasan_penolakan }}</p>
                    <p class="text-muted small">
                        <i class="fas fa-clock me-1"></i>
                        {{ $pemesanan->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
            @endif

            <!-- Tombol Kembali -->
            <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-secondary w-100">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection