@extends('layouts.user')

@section('title', 'Pengajuan Pembelian Pulsa - MPUS')

@section('header')
    <h1 class="h3 mb-2">
        <i class="fas fa-file-import text-primary me-2"></i>PENGAJUAN PEMBELIAN PULSA
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pengajuan Pulsa</li>
        </ol>
    </nav>
@endsection

@section('content')

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong><i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

    <!-- Form Container -->
    <div class="form-container">
        <form action="{{ route('pulsa-requests.store') }}" method="POST" enctype="multipart/form-data" id="pulsaForm">
            @csrf
            
            <div class="form-layout">
                <!-- Left Column - Form Inputs -->
                <div class="left-column">
                    <!-- Judul Pengajuan -->
                    <div class="form-group">
                        <label class="form-label required">Judul Pengajuan</label>
                        <input type="text" 
                               name="judul_pengajuan" 
                               class="form-control" 
                               placeholder="Contoh: Pengajuan Pulsa Oktober 2024"
                               required
                               value="{{ old('judul_pengajuan') }}">
                    </div>

                    <!-- Nomor Surat Permintaan -->
                    <div class="form-group">
                        <label class="form-label required">Nomor Surat Permintaan</label>
                        <input type="text" 
                               name="nomor_surat_permintaan" 
                               class="form-control" 
                               placeholder="Contoh: 103/UN1/2024"
                               required
                               value="{{ old('nomor_surat_permintaan') }}">
                    </div>

                    <!-- Row 1: Program & Kegiatan -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Program</label>
                                <select name="program_id" id="program_id" class="form-select" required>
                                    <option value="">-- Pilih Program --</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                            {{ $program->kode_program }} - {{ $program->nama_program }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Kegiatan</label>
                                <select name="kegiatan_id" id="kegiatan_id" class="form-select" required disabled>
                                    <option value="">-- Pilih Kegiatan --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Output & Sub Output -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Output</label>
                                <select name="output_id" id="output_id" class="form-select" required disabled>
                                    <option value="">-- Pilih Output --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Pilih Sub Output</label>
                                <select name="sub_output_id" id="sub_output_id" class="form-select" disabled>
                                    <option value="">-- Pilih Sub Output --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Komponen & Sub Komponen -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Komponen</label>
                                <select name="komponen_id" id="komponen_id" class="form-select" required disabled>
                                    <option value="">-- Pilih Komponen --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Pilih Sub Komponen</label>
                                <select name="sub_komponen_id" id="sub_komponen_id" class="form-select" disabled>
                                    <option value="">-- Pilih Sub Komponen --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Akun & Detil -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Akun</label>
                                <select name="akun_id" id="akun_id" class="form-select" required disabled>
                                    <option value="">-- Pilih Akun --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Pilih Detil</label>
                                <select name="detil_id" id="detil_id" class="form-select" disabled>
                                    <option value="">-- Pilih Detil --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 5: Jumlah Nomor & Nilai per Nomor -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Kuantitas</label>
                                <input type="number" 
                                       name="jumlah_nomor" 
                                       class="form-control" 
                                       min="1" 
                                       required
                                       id="jumlah_nomor"
                                       value="{{ old('jumlah_nomor') }}"
                                       placeholder="Jumlah nomor">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Harga per Kuantitas (Rp)</label>
                                <input type="number" 
                                       name="nilai_per_nomor" 
                                       class="form-control" 
                                       min="1000" 
                                       step="1000"
                                       required
                                       id="nilai_per_nomor"
                                       value="{{ old('nilai_per_nomor') }}"
                                       placeholder="Harga per nomor">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Upload & Download -->
                <div class="right-column">
                    <!-- Upload Dokumen -->
                    <div class="form-group">
                        <label class="form-label mb-3">Upload Dokumen Pendukung</label>
                        <div class="upload-box" onclick="document.getElementById('dokumen_pendukung').click()">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">
                                Klik untuk upload file
                            </div>
                            <div class="text-muted small">
                                Excel (xlsx, xls)
                            </div>
                            <input type="file" 
                                   name="dokumen_pendukung" 
                                   id="dokumen_pendukung" 
                                   class="d-none"
                                   accept=".pdf,.xlsx,.xls,.doc,.docx,.jpg,.png">
                            <div id="file-name" class="mt-2 small text-primary"></div>
                        </div>
                    </div>

                    <!-- DOWNLOAD TEMPLATE FROM ADMIN -->
                    <div class="template-section" id="templateSection">
                        <div class="template-loading text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Memuat template tersedia...</p>
                        </div>
                    </div>

                    <!-- Total Nilai -->
                    <div class="total-box">
                        <div class="total-label">TOTAL NILAI</div>
                        <div class="total-value" id="display_total">Rp 0</div>
                        <input type="hidden" name="total_nilai" id="total_nilai" value="0">
                    </div>

                    <!-- Status Info -->
                    <div class="status-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            <div>
                                <strong>Status: Draft</strong>
                                <div class="small">Pengajuan akan disimpan sebagai draft</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('user.dashboard') }}" class="btn btn-secondary-custom">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="fas fa-save me-2"></i> Simpan Pengajuan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        /* Form Container */
        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        /* Two Column Layout */
        .form-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        @media (max-width: 992px) {
            .form-layout {
                grid-template-columns: 1fr;
            }
        }
        
        /* Form Groups */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        
        .form-label.required::after {
            content: " *";
            color: #dc3545;
        }
        
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        /* Right Column Special Styles */
        .right-column {
            border-left: 1px solid #eee;
            padding-left: 30px;
        }
        
        @media (max-width: 992px) {
            .right-column {
                border-left: none;
                border-top: 1px solid #eee;
                padding-left: 0;
                padding-top: 30px;
            }
        }
        
        /* Upload Box */
        .upload-box {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            background: #f9f9f9;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .upload-box:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }
        
        .upload-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .upload-text {
            color: #666;
            margin-bottom: 10px;
        }
        
        /* Template Section */
        .template-section {
            margin: 20px 0;
        }

        .template-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e0e7ff;
            transition: all 0.3s;
        }

        .template-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }

        .template-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .template-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .template-title {
            flex: 1;
        }

        .template-title h5 {
            margin: 0;
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }

        .template-title small {
            color: #666;
            font-size: 0.75rem;
        }

        .template-description {
            color: #555;
            font-size: 0.85rem;
            margin-bottom: 15px;
            padding: 10px;
            background: rgba(255,255,255,0.5);
            border-radius: 8px;
        }

        .template-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(0,0,0,0.05);
        }

        .template-date {
            color: #666;
            font-size: 0.75rem;
        }

        .btn-template-download {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.8rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-template-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }

        .template-empty {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px dashed #dee2e6;
            margin: 20px 0;
        }

        .template-empty i {
            font-size: 2.5rem;
            color: #adb5bd;
            margin-bottom: 10px;
        }

        .template-empty h6 {
            color: #495057;
            margin-bottom: 5px;
        }

        .template-empty p {
            color: #6c757d;
            margin-bottom: 5px;
            font-size: 0.85rem;
        }

        .template-empty small {
            color: #adb5bd;
            font-size: 0.75rem;
        }

        .template-loading {
            padding: 30px;
        }
        
        /* Total Box */
        .total-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            text-align: center;
        }
        
        .total-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .total-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 5px;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 8px 25px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-secondary-custom {
            background: #6c757d;
            border: none;
            padding: 8px 25px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary-custom:hover {
            background: #5a6268;
            color: white;
        }
        
        /* Status Info */
        .status-info {
            background: #e8f4ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        
        /* Row spacing */
        .row.g-3 {
            --bs-gutter-x: 1rem;
            --bs-gutter-y: 1rem;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            console.log('Document ready - Pulsa Request Create');
            
            // LOAD TEMPLATE FROM ADMIN
            loadAdminTemplate();
            
            // PROGRAM -> KEGIATAN
            $('#program_id').change(function() {
                var programId = $(this).val();
                console.log('Program selected:', programId);
                
                // Reset semua dropdown
                resetAllDropdowns();
                
                if (programId) {
                    var url = '/pulsa-requests/get-kegiatan/' + programId;
                    console.log('Fetching from URL:', url);
                    
                    $('#kegiatan_id').prop('disabled', false);
                    $('#kegiatan_id').html('<option value="">Loading...</option>');
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Kegiatan received:', data);
                            
                            $('#kegiatan_id').empty().append('<option value="">-- Pilih Kegiatan --</option>');
                            
                            if (data && data.length > 0) {
                                $.each(data, function(index, item) {
                                    $('#kegiatan_id').append('<option value="' + item.id + '">' +
                                        (item.kode_kegiatan || '') + ' - ' + (item.uraian_kegiatan || '') +
                                        '</option>');
                                });
                            } else {
                                $('#kegiatan_id').html('<option value="">Tidak ada kegiatan</option>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            $('#kegiatan_id').html('<option value="">Error memuat kegiatan</option>');
                        }
                    });
                }
            });

            // KEGIATAN -> OUTPUT
            $('#kegiatan_id').change(function() {
                var kegiatanId = $(this).val();
                console.log('Kegiatan selected:', kegiatanId);
                
                resetDropdownsFrom('#kegiatan_id');
                
                if (kegiatanId) {
                    var url = '/pulsa-requests/get-output/' + kegiatanId;
                    console.log('Fetching outputs from:', url);
                    
                    $('#output_id').prop('disabled', false);
                    $('#output_id').html('<option value="">Loading...</option>');
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Outputs received:', data);
                            
                            $('#output_id').empty().append('<option value="">-- Pilih Output --</option>');
                            
                            if (data && data.length > 0) {
                                $.each(data, function(index, item) {
                                    $('#output_id').append('<option value="' + item.id + '">' +
                                        (item.kode_output || '') + ' - ' + (item.uraian_output || '') +
                                        '</option>');
                                });
                            } else {
                                $('#output_id').html('<option value="">Tidak ada output</option>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading outputs:', error);
                            $('#output_id').html('<option value="">Error memuat output</option>');
                        }
                    });
                }
            });

            // OUTPUT -> SUB OUTPUT
            $('#output_id').change(function() {
                var outputId = $(this).val();
                console.log('Output selected:', outputId);
                
                resetDropdownsFrom('#output_id');
                
                if (outputId) {
                    var url = '/pulsa-requests/get-sub-output/' + outputId;
                    console.log('Fetching sub outputs from:', url);
                    
                    $('#sub_output_id').prop('disabled', false);
                    $('#sub_output_id').html('<option value="">Loading...</option>');
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Sub Outputs received:', data);
                            
                            $('#sub_output_id').empty().append('<option value="">-- Pilih Sub Output --</option>');
                            
                            if (data && data.length > 0) {
                                $.each(data, function(index, item) {
                                    $('#sub_output_id').append('<option value="' + item.id + '">' +
                                        (item.kode_sub_output || '') + ' - ' + (item.uraian_sub_output || '') +
                                        '</option>');
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading sub outputs:', error);
                            $('#sub_output_id').html('<option value="">Error memuat sub output</option>');
                        }
                    });
                }
            });

            // SUB OUTPUT -> KOMPONEN
            $('#sub_output_id').change(function() {
                var subOutputId = $(this).val();
                console.log('Sub Output selected:', subOutputId);
                
                resetDropdownsFrom('#sub_output_id');
                
                if (subOutputId) {
                    var url = '/pulsa-requests/get-komponen/' + subOutputId;
                    console.log('Fetching komponen from:', url);
                    
                    $('#komponen_id').prop('disabled', false);
                    $('#komponen_id').html('<option value="">Loading...</option>');
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Komponen received:', data);
                            
                            $('#komponen_id').empty().append('<option value="">-- Pilih Komponen --</option>');
                            
                            if (data && data.length > 0) {
                                $.each(data, function(index, item) {
                                    $('#komponen_id').append('<option value="' + item.id + '">' +
                                        (item.kode_komponen || '') + ' - ' + (item.uraian_komponen || '') +
                                        '</option>');
                                });
                            } else {
                                $('#komponen_id').html('<option value="">Tidak ada komponen</option>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading komponen:', error);
                            $('#komponen_id').html('<option value="">Error memuat komponen</option>');
                        }
                    });
                }
            });

            // KOMPONEN -> SUB KOMPONEN
            $('#komponen_id').change(function() {
                var komponenId = $(this).val();
                console.log('Komponen selected:', komponenId);
                
                resetDropdownsFrom('#komponen_id');
                
                if (komponenId) {
                    var url = '/pulsa-requests/get-sub-komponen/' + komponenId;
                    console.log('Fetching sub komponen from:', url);
                    
                    $('#sub_komponen_id').prop('disabled', false);
                    $('#sub_komponen_id').html('<option value="">Loading...</option>');
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Sub Komponen received:', data);
                            
                            $('#sub_komponen_id').empty().append('<option value="">-- Pilih Sub Komponen --</option>');
                            
                            if (data && data.length > 0) {
                                $.each(data, function(index, item) {
                                    $('#sub_komponen_id').append('<option value="' + item.id + '">' +
                                        (item.kode_sub_komponen || '') + ' - ' + (item.uraian_sub_komponen || '') +
                                        '</option>');
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading sub komponen:', error);
                            $('#sub_komponen_id').html('<option value="">Error memuat sub komponen</option>');
                        }
                    });
                }
            });

            // SUB KOMPONEN -> AKUN
            $('#sub_komponen_id').change(function() {
                var subKomponenId = $(this).val();
                console.log('Sub Komponen selected:', subKomponenId);
                
                resetDropdownsFrom('#sub_komponen_id');
                
                if (subKomponenId) {
                    var url = '/pulsa-requests/get-akun/' + subKomponenId;
                    console.log('Fetching akun from:', url);
                    
                    $('#akun_id').prop('disabled', false);
                    $('#akun_id').html('<option value="">Loading...</option>');
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Akun received:', data);
                            
                            $('#akun_id').empty().append('<option value="">-- Pilih Akun --</option>');
                            
                            if (data && data.length > 0) {
                                $.each(data, function(index, item) {
                                    $('#akun_id').append('<option value="' + item.id + '">' +
                                        (item.kode_akun || '') + ' - ' + (item.uraian_akun || '') +
                                        '</option>');
                                });
                            } else {
                                $('#akun_id').html('<option value="">Tidak ada akun</option>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading akun:', error);
                            $('#akun_id').html('<option value="">Error memuat akun</option>');
                        }
                    });
                }
            });

            // AKUN -> DETIL
            $('#akun_id').change(function() {
                var akunId = $(this).val();
                console.log('Akun selected:', akunId);
                
                resetDropdownsFrom('#akun_id');
                
                if (akunId) {
                    var url = '/pulsa-requests/get-detil/' + akunId;
                    console.log('Fetching detil from:', url);
                    
                    $('#detil_id').prop('disabled', false);
                    $('#detil_id').html('<option value="">Loading...</option>');
                    
                    $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Detil received:', data);
                            
                            $('#detil_id').empty().append('<option value="">-- Pilih Detil --</option>');
                            
                            if (data && data.length > 0) {
                                $.each(data, function(index, item) {
                                    $('#detil_id').append('<option value="' + item.id + '">' +
                                        (item.uraian_detil || '') +
                                        '</option>');
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error loading detil:', error);
                            $('#detil_id').html('<option value="">Error memuat detil</option>');
                        }
                    });
                }
            });

            // FUNGSI LOAD TEMPLATE DARI ADMIN
            function loadAdminTemplate() {
                console.log('Loading template from admin...');
                
                $.ajax({
                    url: '/user/templates/latest',
                    type: 'GET',
                    dataType: 'json',
                    timeout: 10000,
                    success: function(response) {
                        console.log('Template response:', response);
                        
                        if (response.success && response.exists) {
                            const t = response.template;
                            let html = `
                                <div class="template-card">
                                    <div class="template-header">
                                        <div class="template-icon">
                                            <i class="fas fa-file-excel"></i>
                                        </div>
                                        <div class="template-title">
                                            <h5>${t.nama_template}</h5>
                                            <small>Template Excel Penerima Pulsa</small>
                                        </div>
                                    </div>
                                    
                                    ${t.deskripsi ? `
                                        <div class="template-description">
                                            <i class="fas fa-info-circle me-2 text-info"></i>
                                            ${t.deskripsi}
                                        </div>
                                    ` : ''}
                                    
                                    <div class="template-meta">
                                        <span class="template-date">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            Diupload Admin: ${t.created_at}
                                        </span>
                                        <a href="${t.download_url}" class="btn-template-download" target="_blank">
                                            <i class="fas fa-download"></i> Download Template
                                        </a>
                                    </div>
                                </div>
                            `;
                            $('#templateSection').html(html);
                        } else {
                            let html = `
                                <div class="template-empty">
                                    <i class="fas fa-file-excel"></i>
                                    <h6 class="mt-3">Belum Ada Template</h6>
                                    <p class="small">Admin belum mengupload template Excel</p>
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Silakan gunakan template default di bawah
                                    </small>
                                    <div class="mt-3">
                                        <a href="{{ route('download.template.penerima') }}" class="btn btn-outline-success btn-sm">
                                            <i class="fas fa-download me-1"></i> Download Template Default
                                        </a>
                                    </div>
                                </div>
                            `;
                            $('#templateSection').html(html);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        console.error('Response:', xhr.responseText);
                        
                        let errorMessage = 'Terjadi kesalahan';
                        if (status === 'timeout') {
                            errorMessage = 'Request timeout';
                        } else if (xhr.status === 404) {
                            errorMessage = 'Route tidak ditemukan';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error';
                        } else if (xhr.status === 401) {
                            errorMessage = 'Unauthorized - Silakan login ulang';
                        }
                        
                        let html = `
                            <div class="template-empty">
                                <i class="fas fa-exclamation-triangle text-warning"></i>
                                <h6 class="mt-3">Gagal Memuat Template</h6>
                                <p class="small text-danger">${errorMessage}</p>
                                <p class="small text-muted">${error}</p>
                                <div class="mt-3">
                                    <a href="{{ route('download.template.penerima') }}" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-download me-1"></i> Download Template Default
                                    </a>
                                </div>
                                <button onclick="location.reload()" class="btn btn-outline-primary btn-sm mt-2">
                                    <i class="fas fa-sync-alt me-1"></i> Refresh Halaman
                                </button>
                            </div>
                        `;
                        $('#templateSection').html(html);
                    }
                });
            }

            // FUNGSI-FUNGSI LAINNYA
            function resetAllDropdowns() {
                console.log('Resetting all dropdowns');
                var dropdowns = [
                    '#kegiatan_id', '#output_id', '#sub_output_id', 
                    '#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'
                ];
                
                dropdowns.forEach(function(dropdown) {
                    $(dropdown).prop('disabled', true);
                    $(dropdown).html('<option value="">-- Pilih --</option>');
                });
            }

            function resetDropdownsFrom(startFrom) {
                var dropdowns = {
                    '#kegiatan_id': ['#output_id', '#sub_output_id', '#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#output_id': ['#sub_output_id', '#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#sub_output_id': ['#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#komponen_id': ['#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#sub_komponen_id': ['#akun_id', '#detil_id'],
                    '#akun_id': ['#detil_id']
                };
                
                if (dropdowns[startFrom]) {
                    dropdowns[startFrom].forEach(function(fieldId) {
                        $(fieldId).prop('disabled', true);
                        $(fieldId).html('<option value="">-- Pilih --</option>');
                    });
                }
            }

            function calculateTotal() {
                var jumlah = parseInt($('#jumlah_nomor').val()) || 0;
                var nilai = parseInt($('#nilai_per_nomor').val()) || 0;
                var total = jumlah * nilai;
                
                $('#total_nilai').val(total);
                $('#display_total').text('Rp ' + total.toLocaleString('id-ID'));
            }

            // EVENT LAINNYA
            $('#jumlah_nomor, #nilai_per_nomor').on('input', calculateTotal);

            $('#dokumen_pendukung').change(function() {
                var fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $('#file-name').html('<i class="fas fa-file me-1"></i>' + fileName);
                } else {
                    $('#file-name').html('');
                }
            });

            $('#pulsaForm').submit(function(e) {
                var jumlah = $('#jumlah_nomor').val();
                var nilai = $('#nilai_per_nomor').val();
                
                if (jumlah <= 0) {
                    alert('Jumlah nomor harus lebih dari 0');
                    $('#jumlah_nomor').focus();
                    e.preventDefault();
                    return false;
                }
                
                if (nilai <= 0) {
                    alert('Nilai per nomor harus lebih dari 0');
                    $('#nilai_per_nomor').focus();
                    e.preventDefault();
                    return false;
                }
                
                return true;
            });

            calculateTotal();
        });
    </script>
@endpush