@extends('layouts.admin')

@section('title', 'Edit Sub Komponen')
@section('page-title', 'Master Anggaran - Edit Sub Komponen')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Sub Komponen</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.sub-komponen.update', $subKomponen->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="kode_sub_komponen" class="form-label">Kode Sub Komponen <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_sub_komponen') is-invalid @enderror" 
                           id="kode_sub_komponen" name="kode_sub_komponen" value="{{ old('kode_sub_komponen', $subKomponen->kode_sub_komponen) }}" required>
                    @error('kode_sub_komponen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="uraian_sub_komponen" class="form-label">Uraian Sub Komponen <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('uraian_sub_komponen') is-invalid @enderror" 
                              id="uraian_sub_komponen" name="uraian_sub_komponen" rows="3" required>{{ old('uraian_sub_komponen', $subKomponen->uraian_sub_komponen) }}</textarea>
                    @error('uraian_sub_komponen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.master-anggaran.sub-komponen.index') }}" class="btn btn-secondary">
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