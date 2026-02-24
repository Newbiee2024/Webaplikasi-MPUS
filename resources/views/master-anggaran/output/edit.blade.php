@extends('layouts.admin')

@section('title', 'Edit Output')
@section('page-title', 'Master Anggaran - Edit Output')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Output</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.output.update', $output->id) }}" method="POST">
                @csrf
                @method('PUT')
                {{-- HAPUS SELECT PROGRAM --}}
                {{--
                <div class="mb-3">
                    <label for="program_id" class="form-label">Program <span class="text-danger">*</span></label>
                    <select class="form-control @error('program_id') is-invalid @enderror" id="program_id" name="program_id" required>
                        <option value="">Pilih Program</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}" {{ $output->kegiatan->program_id == $program->id ? 'selected' : '' }}>
                                {{ $program->kode_program }} - {{ $program->uraian_program }}
                            </option>
                        @endforeach
                    </select>
                    @error('program_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                --}}
                
                {{-- HAPUS SELECT KEGIATAN --}}
                {{--
                <div class="mb-3">
                    <label for="kegiatan_id" class="form-label">Kegiatan <span class="text-danger">*</span></label>
                    <select class="form-control @error('kegiatan_id') is-invalid @enderror" id="kegiatan_id" name="kegiatan_id" required>
                        <option value="">Pilih Kegiatan</option>
                        @foreach($kegiatans as $kegiatan)
                            <option value="{{ $kegiatan->id }}" {{ $output->kegiatan_id == $kegiatan->id ? 'selected' : '' }}>
                                {{ $kegiatan->kode_kegiatan }} - {{ $kegiatan->uraian_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                    @error('kegiatan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                --}}
                
                <div class="mb-3">
                    <label for="kode_output" class="form-label">Kode Output <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('kode_output') is-invalid @enderror" 
                           id="kode_output" name="kode_output" value="{{ old('kode_output', $output->kode_output) }}" required>
                    @error('kode_output')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="uraian_output" class="form-label">Uraian Output <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('uraian_output') is-invalid @enderror" 
                              id="uraian_output" name="uraian_output" rows="3" required>{{ old('uraian_output', $output->uraian_output) }}</textarea>
                    @error('uraian_output')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.master-anggaran.output.index') }}" class="btn btn-secondary">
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