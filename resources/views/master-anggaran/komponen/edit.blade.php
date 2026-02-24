@extends('layouts.admin')

@section('title', 'Edit Komponen')
@section('page-title', 'Master Anggaran - Edit Komponen')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Komponen</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.komponen.update', $komponen->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="kode_komponen" class="form-label">Kode Komponen <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_komponen') is-invalid @enderror" 
                           id="kode_komponen" name="kode_komponen" value="{{ old('kode_komponen', $komponen->kode_komponen) }}" required>
                    @error('kode_komponen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="uraian_komponen" class="form-label">Uraian Komponen <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('uraian_komponen') is-invalid @enderror" 
                              id="uraian_komponen" name="uraian_komponen" rows="3" required>{{ old('uraian_komponen', $komponen->uraian_komponen) }}</textarea>
                    @error('uraian_komponen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.master-anggaran.komponen.index') }}" class="btn btn-secondary">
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