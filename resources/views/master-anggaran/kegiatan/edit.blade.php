@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Master Anggaran - Edit Kegiatan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Kegiatan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.kegiatan.update', $kegiatan->id) }}" method="POST">
                @csrf
                @method('PUT')
                {{-- HAPUS BAGIAN SELECT PROGRAM --}}
                <div class="mb-3">
                    <label for="kode_kegiatan" class="form-label">Kode Kegiatan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_kegiatan') is-invalid @enderror" 
                           id="kode_kegiatan" name="kode_kegiatan" value="{{ old('kode_kegiatan', $kegiatan->kode_kegiatan) }}" required>
                    @error('kode_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="uraian_kegiatan" class="form-label">Uraian Kegiatan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('uraian_kegiatan') is-invalid @enderror" 
                              id="uraian_kegiatan" name="uraian_kegiatan" rows="3" required>{{ old('uraian_kegiatan', $kegiatan->uraian_kegiatan) }}</textarea>
                    @error('uraian_kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.master-anggaran.kegiatan.index') }}" class="btn btn-secondary">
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