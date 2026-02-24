@extends('layouts.admin')

@section('title', 'Tambah Detil')
@section('page-title', 'Master Anggaran - Tambah Detil')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Detil Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.master-anggaran.detil.store') }}" method="POST">
                @csrf
                
                <!-- Field untuk menyimpan akun_id yang akan dipilih -->
                <input type="hidden" name="selected_akun_id" id="selected_akun_id" value="">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="program_id" class="form-label">Program <span class="text-danger">*</span></label>
                        <select class="form-control @error('program_id') is-invalid @enderror" 
                                id="program_id" required>
                            <option value="">Pilih Program</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}">
                                    {{ $program->kode_program }} - {{ $program->uraian_program }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="kegiatan_id" class="form-label">Kegiatan <span class="text-danger">*</span></label>
                        <select class="form-control" id="kegiatan_id" required disabled>
                            <option value="">Pilih Program Terlebih Dahulu</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="output_id" class="form-label">Output <span class="text-danger">*</span></label>
                        <select class="form-control" id="output_id" required disabled>
                            <option value="">Pilih Kegiatan Terlebih Dahulu</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sub_output_id" class="form-label">Sub Output <span class="text-danger">*</span></label>
                        <select class="form-control" id="sub_output_id" required disabled>
                            <option value="">Pilih Output Terlebih Dahulu</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="komponen_id" class="form-label">Komponen <span class="text-danger">*</span></label>
                        <select class="form-control" id="komponen_id" required disabled>
                            <option value="">Pilih Sub Output Terlebih Dahulu</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sub_komponen_id" class="form-label">Sub Komponen <span class="text-danger">*</span></label>
                        <select class="form-control" id="sub_komponen_id" required disabled>
                            <option value="">Pilih Komponen Terlebih Dahulu</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="akun_id" class="form-label">Akun <span class="text-danger">*</span></label>
                        <select class="form-control @error('akun_id') is-invalid @enderror" 
                                id="akun_id" name="akun_id" required disabled>
                            <option value="">Pilih Sub Komponen Terlebih Dahulu</option>
                        </select>
                        @error('akun_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="uraian_detil" class="form-label">Uraian Detil <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('uraian_detil') is-invalid @enderror" 
                                  id="uraian_detil" name="uraian_detil" rows="1" required>{{ old('uraian_detil') }}</textarea>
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
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    console.log('Master Detil Create Script Loaded');
    
    // Fungsi untuk enable/disable dropdown
    function enableDropdown(selectId) {
        $(selectId).prop('disabled', false);
    }

    function resetDropdown(selectId, placeholder) {
        $(selectId).prop('disabled', true);
        $(selectId).html('<option value="">' + placeholder + '</option>');
    }

    // Reset semua dropdown ke bawah
    function resetLowerDropdowns(startFrom) {
        const dropdowns = [
            '#kegiatan_id', '#output_id', '#sub_output_id', 
            '#komponen_id', '#sub_komponen_id', '#akun_id'
        ];
        
        let startIndex = dropdowns.indexOf(startFrom) + 1;
        for (let i = startIndex; i < dropdowns.length; i++) {
            $(dropdowns[i]).prop('disabled', true);
            $(dropdowns[i]).html('<option value="">Pilih ' + 
                $(dropdowns[i-1]).find('option:selected').text() + ' Terlebih Dahulu</option>');
        }
    }

    // PROGRAM CHANGE
    $('#program_id').change(function() {
        var programId = $(this).val();
        console.log('Program selected:', programId);
        
        // Reset semua dropdown setelah program
        resetDropdown('#kegiatan_id', 'Pilih Program Terlebih Dahulu');
        resetDropdown('#output_id', 'Pilih Kegiatan Terlebih Dahulu');
        resetDropdown('#sub_output_id', 'Pilih Output Terlebih Dahulu');
        resetDropdown('#komponen_id', 'Pilih Sub Output Terlebih Dahulu');
        resetDropdown('#sub_komponen_id', 'Pilih Komponen Terlebih Dahulu');
        resetDropdown('#akun_id', 'Pilih Sub Komponen Terlebih Dahulu');
        
        if (programId) {
            var url = "{{ route('admin.master-anggaran.detil.get-kegiatan', ':id') }}".replace(':id', programId);
            console.log('Fetching from:', url);
            
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Kegiatan received:', data);
                    
                    $('#kegiatan_id').empty().append('<option value="">Pilih Kegiatan</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#kegiatan_id').append('<option value="' + item.id + '">' + 
                                (item.kode_kegiatan || '') + ' - ' + (item.uraian_kegiatan || '') + '</option>');
                        });
                        enableDropdown('#kegiatan_id');
                    } else {
                        $('#kegiatan_id').html('<option value="">Tidak ada kegiatan</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    console.log('Response:', xhr.responseText);
                    $('#kegiatan_id').html('<option value="">Error memuat kegiatan</option>');
                    alert('Gagal memuat kegiatan. Cek console untuk detail.');
                }
            });
        }
    });

    // KEGIATAN CHANGE
    $('#kegiatan_id').change(function() {
        var kegiatanId = $(this).val();
        console.log('Kegiatan selected:', kegiatanId);
        
        resetDropdown('#output_id', 'Pilih Kegiatan Terlebih Dahulu');
        resetDropdown('#sub_output_id', 'Pilih Output Terlebih Dahulu');
        resetDropdown('#komponen_id', 'Pilih Sub Output Terlebih Dahulu');
        resetDropdown('#sub_komponen_id', 'Pilih Komponen Terlebih Dahulu');
        resetDropdown('#akun_id', 'Pilih Sub Komponen Terlebih Dahulu');
        
        if (kegiatanId) {
            var url = "{{ route('admin.master-anggaran.detil.get-output', ':id') }}".replace(':id', kegiatanId);
            
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Output received:', data);
                    
                    $('#output_id').empty().append('<option value="">Pilih Output</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#output_id').append('<option value="' + item.id + '">' + 
                                (item.kode_output || '') + ' - ' + (item.uraian_output || '') + '</option>');
                        });
                        enableDropdown('#output_id');
                    } else {
                        $('#output_id').html('<option value="">Tidak ada output</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    $('#output_id').html('<option value="">Error memuat output</option>');
                }
            });
        }
    });

    // OUTPUT CHANGE
    $('#output_id').change(function() {
        var outputId = $(this).val();
        console.log('Output selected:', outputId);
        
        resetDropdown('#sub_output_id', 'Pilih Output Terlebih Dahulu');
        resetDropdown('#komponen_id', 'Pilih Sub Output Terlebih Dahulu');
        resetDropdown('#sub_komponen_id', 'Pilih Komponen Terlebih Dahulu');
        resetDropdown('#akun_id', 'Pilih Sub Komponen Terlebih Dahulu');
        
        if (outputId) {
            var url = "{{ route('admin.master-anggaran.detil.get-sub-output', ':id') }}".replace(':id', outputId);
            
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Sub Output received:', data);
                    
                    $('#sub_output_id').empty().append('<option value="">Pilih Sub Output</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#sub_output_id').append('<option value="' + item.id + '">' + 
                                (item.kode_sub_output || '') + ' - ' + (item.uraian_sub_output || '') + '</option>');
                        });
                        enableDropdown('#sub_output_id');
                    } else {
                        $('#sub_output_id').html('<option value="">Tidak ada sub output</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    $('#sub_output_id').html('<option value="">Error memuat sub output</option>');
                }
            });
        }
    });

    // SUB OUTPUT CHANGE
    $('#sub_output_id').change(function() {
        var subOutputId = $(this).val();
        console.log('Sub Output selected:', subOutputId);
        
        resetDropdown('#komponen_id', 'Pilih Sub Output Terlebih Dahulu');
        resetDropdown('#sub_komponen_id', 'Pilih Komponen Terlebih Dahulu');
        resetDropdown('#akun_id', 'Pilih Sub Komponen Terlebih Dahulu');
        
        if (subOutputId) {
            var url = "{{ route('admin.master-anggaran.detil.get-komponen', ':id') }}".replace(':id', subOutputId);
            
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Komponen received:', data);
                    
                    $('#komponen_id').empty().append('<option value="">Pilih Komponen</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#komponen_id').append('<option value="' + item.id + '">' + 
                                (item.kode_komponen || '') + ' - ' + (item.uraian_komponen || '') + '</option>');
                        });
                        enableDropdown('#komponen_id');
                    } else {
                        $('#komponen_id').html('<option value="">Tidak ada komponen</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    $('#komponen_id').html('<option value="">Error memuat komponen</option>');
                }
            });
        }
    });

    // KOMPONEN CHANGE
    $('#komponen_id').change(function() {
        var komponenId = $(this).val();
        console.log('Komponen selected:', komponenId);
        
        resetDropdown('#sub_komponen_id', 'Pilih Komponen Terlebih Dahulu');
        resetDropdown('#akun_id', 'Pilih Sub Komponen Terlebih Dahulu');
        
        if (komponenId) {
            var url = "{{ route('admin.master-anggaran.detil.get-sub-komponen', ':id') }}".replace(':id', komponenId);
            
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Sub Komponen received:', data);
                    
                    $('#sub_komponen_id').empty().append('<option value="">Pilih Sub Komponen</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#sub_komponen_id').append('<option value="' + item.id + '">' + 
                                (item.kode_sub_komponen || '') + ' - ' + (item.uraian_sub_komponen || '') + '</option>');
                        });
                        enableDropdown('#sub_komponen_id');
                    } else {
                        $('#sub_komponen_id').html('<option value="">Tidak ada sub komponen</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    $('#sub_komponen_id').html('<option value="">Error memuat sub komponen</option>');
                }
            });
        }
    });

    // SUB KOMPONEN CHANGE
    $('#sub_komponen_id').change(function() {
        var subKomponenId = $(this).val();
        console.log('Sub Komponen selected:', subKomponenId);
        
        resetDropdown('#akun_id', 'Pilih Sub Komponen Terlebih Dahulu');
        
        if (subKomponenId) {
            var url = "{{ route('admin.master-anggaran.detil.get-akun', ':id') }}".replace(':id', subKomponenId);
            
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Akun received:', data);
                    
                    $('#akun_id').empty().append('<option value="">Pilih Akun</option>');
                    
                    if (data && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#akun_id').append('<option value="' + item.id + '">' + 
                                (item.kode_akun || '') + ' - ' + (item.uraian_akun || '') + '</option>');
                        });
                        enableDropdown('#akun_id');
                    } else {
                        $('#akun_id').html('<option value="">Tidak ada akun</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    $('#akun_id').html('<option value="">Error memuat akun</option>');
                }
            });
        }
    });
});
</script>
@endpush
@endsection