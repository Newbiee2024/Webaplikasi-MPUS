@extends('layouts.admin')

@section('title', 'Edit Detil')
@section('page-title', 'Master Anggaran - Edit Detil')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Detil</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.detil.update', $detil->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="program_id" class="form-label">Program</label>
                        <select class="form-control" id="program_id">
                            <option value="">Pilih Program</option>
                            @foreach($programs as $prog)
                                <option value="{{ $prog->id }}" 
                                    {{ $selectedProgramId == $prog->id ? 'selected' : '' }}>
                                    {{ $prog->kode_program }} - {{ $prog->uraian_program }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="kegiatan_id" class="form-label">Kegiatan</label>
                        <select class="form-control" id="kegiatan_id">
                            <option value="">Pilih Kegiatan</option>
                            @foreach($kegiatans as $keg)
                                <option value="{{ $keg->id }}" 
                                    {{ $selectedKegiatanId == $keg->id ? 'selected' : '' }}>
                                    {{ $keg->kode_kegiatan }} - {{ $keg->uraian_kegiatan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="output_id" class="form-label">Output</label>
                        <select class="form-control" id="output_id">
                            <option value="">Pilih Output</option>
                            @foreach($outputs as $out)
                                <option value="{{ $out->id }}" 
                                    {{ $selectedOutputId == $out->id ? 'selected' : '' }}>
                                    {{ $out->kode_output }} - {{ $out->uraian_output }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sub_output_id" class="form-label">Sub Output</label>
                        <select class="form-control" id="sub_output_id">
                            <option value="">Pilih Sub Output</option>
                            @foreach($subOutputs as $subOut)
                                <option value="{{ $subOut->id }}" 
                                    {{ $selectedSubOutputId == $subOut->id ? 'selected' : '' }}>
                                    {{ $subOut->kode_sub_output }} - {{ $subOut->uraian_sub_output }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="komponen_id" class="form-label">Komponen</label>
                        <select class="form-control" id="komponen_id">
                            <option value="">Pilih Komponen</option>
                            @foreach($komponens as $komp)
                                <option value="{{ $komp->id }}" 
                                    {{ $selectedKomponenId == $komp->id ? 'selected' : '' }}>
                                    {{ $komp->kode_komponen }} - {{ $komp->uraian_komponen }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sub_komponen_id" class="form-label">Sub Komponen</label>
                        <select class="form-control" id="sub_komponen_id">
                            <option value="">Pilih Sub Komponen</option>
                            @foreach($subKomponens as $subKomp)
                                <option value="{{ $subKomp->id }}" 
                                    {{ $selectedSubKomponenId == $subKomp->id ? 'selected' : '' }}>
                                    {{ $subKomp->kode_sub_komponen }} - {{ $subKomp->uraian_sub_komponen }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="akun_id" class="form-label">Akun <span class="text-danger">*</span></label>
                        <select class="form-control @error('akun_id') is-invalid @enderror" 
                                id="akun_id" name="akun_id" required>
                            <option value="">Pilih Akun</option>
                            @foreach($akuns as $akn)
                                <option value="{{ $akn->id }}" {{ $selectedAkunId == $akn->id ? 'selected' : '' }}>
                                    {{ $akn->kode_akun }} - {{ $akn->uraian_akun }}
                                </option>
                            @endforeach
                        </select>
                        @error('akun_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="uraian_detil" class="form-label">Uraian Detil <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('uraian_detil') is-invalid @enderror" 
                                  id="uraian_detil" name="uraian_detil" rows="1" required>{{ old('uraian_detil', $detil->uraian_detil) }}</textarea>
                        @error('uraian_detil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.master-anggaran.detil.index') }}" class="btn btn-secondary">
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