@extends('layouts.admin')

@section('title', 'Tambah Template Baru')
@section('page-title', 'Tambah Template Baru')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Form Tambah Template</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Nama Template -->
                <div class="mb-3 row">
                    <label for="nama_template" class="col-sm-3 col-form-label text-end">
                        Nama Template <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-9">
                        <input type="text" 
                               class="form-control @error('nama_template') is-invalid @enderror" 
                               id="nama_template" 
                               name="nama_template" 
                               value="{{ old('nama_template') }}"
                               placeholder="Masukkan nama template"
                               required>
                        @error('nama_template')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-3 row">
                    <label for="deskripsi" class="col-sm-3 col-form-label text-end">
                        Deskripsi
                    </label>
                    <div class="col-sm-9">
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4"
                                  placeholder="Masukkan deskripsi template (opsional)">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Upload File -->
                <div class="mb-3 row">
                    <label for="file_excel" class="col-sm-3 col-form-label text-end">
                        Upload Template Excel <span class="text-danger">*</span>
                    </label>
                    <div class="col-sm-9">
                        <input type="file" 
                               class="form-control @error('file_excel') is-invalid @enderror" 
                               id="file_excel" 
                               name="file_excel" 
                               accept=".xlsx,.xls,.csv"
                               required>
                        <div class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Format yang diterima: .xlsx, .xls, .csv (Maks. 2MB)
                        </div>
                        @error('file_excel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Preview File Name (JavaScript) -->
                <div class="mb-3 row" id="file-preview" style="display: none;">
                    <div class="col-sm-9 offset-sm-3">
                        <div class="alert alert-info py-2">
                            <i class="fas fa-file-excel me-2"></i>
                            <span id="file-name"></span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="row">
                    <div class="col-sm-9 offset-sm-3">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-save me-2"></i>Simpan Template
                        </button>
                        <a href="{{ route('admin.templates.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>
                </div>
            </form>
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
        
        if (this.files && this.files[0]) {
            fileName.textContent = this.files[0].name;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });
</script>
@endpush