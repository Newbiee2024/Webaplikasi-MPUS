@extends('layouts.admin')

@section('title', 'Edit Sub Output')
@section('page-title', 'Master Anggaran - Edit Sub Output')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Sub Output</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.sub-output.update', $subOutput->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <!-- Hapus field output_id -->
                
                <div class="mb-3">
                    <label for="kode_sub_output" class="form-label">Kode Sub Output <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_sub_output') is-invalid @enderror" 
                           id="kode_sub_output" name="kode_sub_output" 
                           value="{{ old('kode_sub_output', $subOutput->kode_sub_output) }}" required>
                    @error('kode_sub_output')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="uraian_sub_output" class="form-label">Uraian Sub Output <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('uraian_sub_output') is-invalid @enderror" 
                              id="uraian_sub_output" name="uraian_sub_output" rows="3" required>{{ old('uraian_sub_output', $subOutput->uraian_sub_output) }}</textarea>
                    @error('uraian_sub_output')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.master-anggaran.sub-output.index') }}" class="btn btn-secondary">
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