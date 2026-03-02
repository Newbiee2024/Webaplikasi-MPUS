@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tambah Data Rekanan</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.dipa.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="produk" class="form-label">Produk <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('produk') is-invalid @enderror" 
                               id="produk" name="produk" value="{{ old('produk') }}" 
                               placeholder="Masukkan produk" required>
                        @error('produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nama_perusahaan" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_perusahaan') is-invalid @enderror" 
                               id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" 
                               placeholder="Masukkan nama perusahaan" required>
                        @error('nama_perusahaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nama_rekanan" class="form-label">Nama Rekanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_rekanan') is-invalid @enderror" 
                               id="nama_rekanan" name="nama_rekanan" value="{{ old('nama_rekanan') }}" 
                               placeholder="Masukkan nama rekanan" required>
                        @error('nama_rekanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="alamat" class="form-label">Alamat Perusahaan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3" 
                                  placeholder="Masukkan alamat lengkap perusahaan" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="penanggung_jawab" class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('penanggung_jawab') is-invalid @enderror" 
                               id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" 
                               placeholder="Masukkan nama penanggung jawab" required>
                        @error('penanggung_jawab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jabatan_penanggung_jawab" class="form-label">Penanggung Jawab Perusahaan</label>
                        <input type="text" class="form-control @error('jabatan_penanggung_jawab') is-invalid @enderror" 
                               id="jabatan_penanggung_jawab" name="jabatan_penanggung_jawab" 
                               value="{{ old('jabatan_penanggung_jawab') }}" 
                               placeholder="Masukkan jabatan (contoh: Direktur)">
                        @error('jabatan_penanggung_jawab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Opsional, isi jika ada</small>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-3">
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