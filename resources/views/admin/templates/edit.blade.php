@extends('layouts.admin')

@section('title', 'Edit Template')
@section('page-title', 'Edit Template')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Form Edit Template</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.templates.update', $template) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Nama Template -->
                <div class="mb-3 row">
                    <label for="nama_template" class="col-sm-3 col-form-label text-end fw-bold">
                        Nama Template <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-9">
                        <input type="text" 
                               class="form-control @error('nama_template') is-invalid @enderror form-control-lg" 
                               id="nama_template" 
                               name="nama_template" 
                               value="{{ old('nama_template', $template->nama_template) }}"
                               placeholder="Masukkan nama template"
                               required>
                        @error('nama_template')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-3 row">
                    <label for="deskripsi" class="col-sm-3 col-form-label text-end fw-bold">
                        Deskripsi
                    </label>
                    <div class="col-sm-9">
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4"
                                  placeholder="Masukkan deskripsi template (opsional)">{{ old('deskripsi', $template->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Deskripsi singkat tentang template ini
                        </div>
                    </div>
                </div>

                <!-- File Saat Ini -->
                @if($template->file_excel)
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label text-end fw-bold">
                        File Excel Saat Ini
                    </label>
                    <div class="col-sm-9">
                        <div class="d-flex align-items-center p-3 border rounded bg-light">
                            <i class="fas fa-file-excel text-success fa-2x me-3"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ basename($template->file_excel) }}</div>
                                <small class="text-muted">
                                    Ukuran: {{ number_format(Storage::disk('public')->size($template->file_excel) / 1024, 2) }} KB
                                </small>
                            </div>
                            <a href="{{ route('admin.templates.download', $template) }}" 
                               class="btn btn-info text-white">
                                <i class="fas fa-download me-2"></i>Download
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Upload File Baru -->
                <div class="mb-3 row">
                    <label for="file_excel" class="col-sm-3 col-form-label text-end fw-bold">
                        Upload Template Excel Baru
                    </label>
                    <div class="col-sm-9">
                        <div class="input-group">
                            <input type="file" 
                                   class="form-control @error('file_excel') is-invalid @enderror" 
                                   id="file_excel" 
                                   name="file_excel" 
                                   accept=".xlsx,.xls,.csv"
                                   aria-describedby="fileHelp">
                            <button class="btn btn-outline-secondary" type="button" id="clearFile">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        @error('file_excel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <!-- File Info -->
                        <div id="fileHelp" class="form-text text-muted mt-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Format yang diterima: .xlsx, .xls, .csv (Maks. 2MB). 
                            <span class="text-warning">Kosongkan jika tidak ingin mengubah file.</span>
                        </div>
                        
                        <!-- Preview File -->
                        <div class="mt-2" id="file-preview" style="display: none;">
                            <div class="alert alert-info py-2 mb-0">
                                <i class="fas fa-file-excel me-2"></i>
                                File baru: <span id="file-name" class="fw-bold"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Template -->
                <div class="mb-3 row">
                    <div class="col-sm-9 offset-sm-3">
                        <div class="card bg-light">
                            <div class="card-body py-2">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Dibuat: {{ $template->created_at->format('d/m/Y H:i') }}
                                </small>
                                @if($template->created_at != $template->updated_at)
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-edit me-1"></i>
                                    Diupdate: {{ $template->updated_at->format('d/m/Y H:i') }}
                                </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="row mt-4">
                    <div class="col-sm-9 offset-sm-3">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-save me-2"></i>Update Template
                        </button>
                        <a href="{{ route('admin.templates.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="button" class="btn btn-outline-danger" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus template <strong>"{{ $template->nama_template }}"</strong>?</p>
                <p class="text-danger mb-0"><small>Tindakan ini tidak dapat dibatalkan.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.templates.destroy', $template) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview file name when selected
    document.getElementById('file_excel').addEventListener('change', function(e) {
        const preview = document.getElementById('file-preview');
        const fileName = document.getElementById('file-name');
        const clearBtn = document.getElementById('clearFile');
        
        if (this.files && this.files[0]) {
            fileName.textContent = this.files[0].name;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    // Clear file input
    document.getElementById('clearFile').addEventListener('click', function() {
        const fileInput = document.getElementById('file_excel');
        fileInput.value = '';
        document.getElementById('file-preview').style.display = 'none';
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endpush