@extends('layouts.admin')

@section('title', 'Edit Download')
@section('page-title', 'Download - Edit Data')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Data Download</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.download.update', $download->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" name="tanggal" value="{{ old('tanggal', $download->tanggal->format('Y-m-d')) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pemesan" class="form-label">Pemesan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('pemesan') is-invalid @enderror" 
                           id="pemesan" name="pemesan" value="{{ old('pemesan', $download->pemesan) }}" required>
                    @error('pemesan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="uraian_detil" class="form-label">Uraian Detil <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('uraian_detil') is-invalid @enderror" 
                              id="uraian_detil" name="uraian_detil" rows="3" required>{{ old('uraian_detil', $download->uraian_detil) }}</textarea>
                    @error('uraian_detil')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.download.index') }}" class="btn btn-secondary">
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