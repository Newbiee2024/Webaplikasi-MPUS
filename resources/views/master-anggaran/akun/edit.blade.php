@extends('layouts.admin')

@section('title', 'Edit Akun')
@section('page-title', 'Master Anggaran - Akun')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Akun</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.akun.update', $akun->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kode_akun" class="form-label">Kode Akun <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kode_akun') is-invalid @enderror" 
                               id="kode_akun" name="kode_akun" value="{{ old('kode_akun', $akun->kode_akun) }}" 
                               placeholder="Contoh: 521219" required>
                        @error('kode_akun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="uraian_akun" class="form-label">Uraian Akun <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('uraian_akun') is-invalid @enderror" 
                               id="uraian_akun" name="uraian_akun" value="{{ old('uraian_akun', $akun->uraian_akun) }}"
                               placeholder="Contoh: Belanja Barang Operasional" required>
                        @error('uraian_akun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('admin.master-anggaran.akun.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection