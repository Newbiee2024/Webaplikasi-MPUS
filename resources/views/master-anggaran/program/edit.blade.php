@extends('layouts.admin')

@section('title', 'Edit Program')
@section('page-title', 'Master Anggaran - Edit Program')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Program</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.program.update', $program->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="kode_program" class="form-label">Kode Program <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_program') is-invalid @enderror" 
                           id="kode_program" name="kode_program" value="{{ old('kode_program', $program->kode_program) }}" required>
                    @error('kode_program')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="uraian_program" class="form-label">Uraian Program <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('uraian_program') is-invalid @enderror" 
                              id="uraian_program" name="uraian_program" rows="3" required>{{ old('uraian_program', $program->uraian_program) }}</textarea>
                    @error('uraian_program')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.master-anggaran.program.index') }}" class="btn btn-secondary">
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