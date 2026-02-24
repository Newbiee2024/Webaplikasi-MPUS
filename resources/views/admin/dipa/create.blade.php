@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tambah Data</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.dipa.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="produk" class="form-label">Produk <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('produk') is-invalid @enderror" 
                           id="produk" name="produk" value="{{ old('produk') }}" required>
                    @error('produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_rekanan" class="form-label">Nama Rekanan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_rekanan') is-invalid @enderror" 
                           id="nama_rekanan" name="nama_rekanan" value="{{ old('nama_rekanan') }}" required>
                    @error('nama_rekanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                              id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="penanggung_jawab" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('penanggung_jawab') is-invalid @enderror" 
                           id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" required>
                    @error('penanggung_jawab')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.dipa.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection