@extends('layouts.user')

@section('title', 'Edit Pengajuan Pulsa - MPUS')

@section('header')
    <h1 class="h3 mb-2">
        <i class="fas fa-edit text-warning me-2"></i>EDIT PENGAJUAN PEMBELIAN PULSA
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pulsa-requests.index') }}">Daftar Pengajuan</a></li>
            <li class="breadcrumb-item active">Edit Pengajuan</li>
        </ol>
    </nav>
@endsection

@section('content')
    <!-- Form Container -->
    <div class="form-container">
        <form action="{{ route('pulsa-requests.update', $pulsaRequest->id) }}" method="POST" enctype="multipart/form-data" id="pulsaForm">
            @csrf
            @method('PUT')
            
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
                               value="{{ old('judul_pengajuan', $pulsaRequest->judul_pengajuan) }}">
                    </div>

                    <!-- Nomor Surat Permintaan -->
                    <div class="form-group">
                        <label class="form-label required">Nomor Surat Permintaan</label>
                        <input type="text" 
                               name="nomor_surat_permintaan" 
                               class="form-control" 
                               placeholder="Contoh: 103/UN1/2024"
                               required
                               value="{{ old('nomor_surat_permintaan', $pulsaRequest->nomor_surat_permintaan) }}">
                    </div>

                    <!-- Row 1: Program & Kegiatan -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Program</label>
                                <select name="program_id" id="program_id" class="form-select" required>
                                    <option value="">-- Pilih Program --</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" 
                                            {{ old('program_id', $pulsaRequest->program_id) == $program->id ? 'selected' : '' }}>
                                            {{ $program->kode_program }} - {{ $program->uraian_program }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Kegiatan</label>
                                <select name="kegiatan_id" id="kegiatan_id" class="form-select" required>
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
                                <select name="output_id" id="output_id" class="form-select" required>
                                    <option value="">-- Pilih Output --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Pilih Sub Output</label>
                                <select name="sub_output_id" id="sub_output_id" class="form-select">
                                    <option value="">-- Pilih Sub Output (Opsional) --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Komponen & Sub Komponen -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Komponen</label>
                                <select name="komponen_id" id="komponen_id" class="form-select" required>
                                    <option value="">-- Pilih Komponen --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Pilih Sub Komponen</label>
                                <select name="sub_komponen_id" id="sub_komponen_id" class="form-select">
                                    <option value="">-- Pilih Sub Komponen (Opsional) --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Akun & Detil -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label required">Pilih Akun</label>
                                <select name="akun_id" id="akun_id" class="form-select" required>
                                    <option value="">-- Pilih Akun --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Pilih Detil</label>
                                <select name="detil_id" id="detil_id" class="form-select">
                                    <option value="">-- Pilih Detil (Opsional) --</option>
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
                                       value="{{ old('jumlah_nomor', $pulsaRequest->jumlah_nomor) }}"
                                       placeholder="Kuantitas">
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
                                       value="{{ old('Harga_per_Kuantitas', $pulsaRequest->nilai_per_nomor) }}"
                                       placeholder="Harga per nomor">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Upload & Download -->
                <div class="right-column">
                    <!-- Dokumen Saat Ini -->
                    @if($pulsaRequest->dokumen_pendukung)
                    <div class="document-info">
                        <h5><i class="fas fa-file-alt me-2"></i>Dokumen Saat Ini</h5>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <div>
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <span class="text-truncate" style="max-width: 200px; display: inline-block;">
                                    {{ basename($pulsaRequest->dokumen_pendukung) }}
                                </span>
                            </div>
                            <a href="{{ asset('storage/' . $pulsaRequest->dokumen_pendukung) }}" 
                               target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i> Lihat
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Upload Dokumen Baru -->
<div class="form-group">
    <label class="form-label mb-3">
        @if($pulsaRequest->dokumen_pendukung)
            Ganti Dokumen Pendukung
        @else
            Upload Dokumen Pendukung
        @endif
    </label>
    <div class="upload-box" onclick="document.getElementById('dokumen_pendukung').click()">
        <div class="upload-icon">
            <i class="fas fa-cloud-upload-alt"></i>
        </div>
        <div class="upload-text">
            @if($pulsaRequest->dokumen_pendukung)
                Klik untuk ganti file
            @else
                Klik untuk upload file
            @endif
        </div>
        <div class="text-muted small">
            PDF, Excel (xlsx, xls), DOC, DOCX, JPG, PNG (Max 2MB)
        </div>
        <input type="file" 
               name="dokumen_pendukung" 
               id="dokumen_pendukung" 
               class="d-none"
               accept=".pdf,.xlsx,.xls,.doc,.docx,.jpg,.png">  <!-- Tambahkan .xlsx,.xls -->
        <div id="file-name" class="mt-2 small text-primary"></div>
    </div>
</div>

                    <!-- Total Nilai -->
                    <div class="total-box">
                        <div class="total-label">TOTAL NILAI</div>
                        <div class="total-value" id="display_total">Rp 0</div>
                        <input type="hidden" name="total_nilai" id="total_nilai" value="{{ $pulsaRequest->total_nilai }}">
                    </div>

                    <!-- Status Info -->
                    <div class="status-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle text-warning me-2"></i>
                            <div>
                                <strong>Status: {{ ucfirst($pulsaRequest->status) }}</strong>
                                <div class="small">
                                    @if($pulsaRequest->status === 'draft')
                                    Pengajuan masih dalam draft. Setelah diedit, status tetap draft.
                                    @elseif($pulsaRequest->status === 'pending')
                                    Pengajuan sedang menunggu persetujuan.
                                    @elseif($pulsaRequest->status === 'approved')
                                    Pengajuan sudah disetujui.
                                    @elseif($pulsaRequest->status === 'rejected')
                                    Pengajuan ditolak.
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('pulsa-requests.index') }}" class="btn btn-secondary-custom">
                    <i class="fas fa-times me-2"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="fas fa-save me-2"></i> Update Pengajuan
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
        
        /* Document Info */
        .document-info {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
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
        
        /* Status Info */
        .status-info {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        
        /* Action Buttons - Perkecil ukuran */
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
    padding: 8px 25px;  /* KECILKAN */
    border-radius: 6px;
    color: white;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.3s;
}

.btn-secondary-custom {
    background: #6c757d;
    border: none;
    padding: 8px 25px;  /* KECILKAN */
    border-radius: 6px;
    color: white;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.3s;
}
        
        .btn-secondary-custom:hover {
            background: #5a6268;
            color: white;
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
            // Simpan ID yang ada untuk cascade loading
            var programId = "{{ $pulsaRequest->program_id }}";
            var kegiatanId = "{{ $pulsaRequest->kegiatan_id }}";
            var outputId = "{{ $pulsaRequest->output_id }}";
            var subOutputId = "{{ $pulsaRequest->sub_output_id }}";
            var komponenId = "{{ $pulsaRequest->komponen_id }}";
            var subKomponenId = "{{ $pulsaRequest->sub_komponen_id }}";
            var akunId = "{{ $pulsaRequest->akun_id }}";
            var detilId = "{{ $pulsaRequest->detil_id }}";

            // Fungsi untuk load cascade data
            function loadCascadeData() {
                if (programId) {
                    loadKegiatan(programId, function() {
                        if (kegiatanId) {
                            loadOutput(kegiatanId, function() {
                                if (outputId) {
                                    loadSubOutput(outputId, function() {
                                        if (subOutputId) {
                                            loadKomponen(subOutputId, function() {
                                                if (komponenId) {
                                                    loadSubKomponen(komponenId, function() {
                                                        if (subKomponenId) {
                                                            loadAkun(subKomponenId, function() {
                                                                if (akunId) {
                                                                    loadDetil(akunId);
                                                                }
                                                            });
                                                        }
                                                    });
                                                }
                                            });
                                        }
                                    });
                                }
                            });
                        }
                    });
                }
            }

            // Fungsi load kegiatan
            function loadKegiatan(programId, callback) {
                if (!programId) return;
                
                $('#kegiatan_id').prop('disabled', false);
                $.get('/pulsa-requests/get-kegiatan/' + programId, function(data) {
                    $('#kegiatan_id').html('<option value="">-- Pilih Kegiatan --</option>');
                    $.each(data, function(key, value) {
                        $('#kegiatan_id').append('<option value="'+value.id+'" '+ (value.id == kegiatanId ? 'selected' : '') +'>'+value.kode_kegiatan+' - '+value.uraian_kegiatan+'</option>');
                    });
                    if (callback) callback();
                });
            }

            // Fungsi load output
            function loadOutput(kegiatanId, callback) {
                if (!kegiatanId) return;
                
                $('#output_id').prop('disabled', false);
                $.get('/pulsa-requests/get-output/' + kegiatanId, function(data) {
                    $('#output_id').html('<option value="">-- Pilih Output --</option>');
                    $.each(data, function(key, value) {
                        $('#output_id').append('<option value="'+value.id+'" '+ (value.id == outputId ? 'selected' : '') +'>'+value.kode_output+' - '+value.uraian_output+'</option>');
                    });
                    if (callback) callback();
                });
            }

            // Fungsi load sub output
            function loadSubOutput(outputId, callback) {
                if (!outputId) return;
                
                $('#sub_output_id').prop('disabled', false);
                $.get('/pulsa-requests/get-sub-output/' + outputId, function(data) {
                    $('#sub_output_id').html('<option value="">-- Pilih Sub Output --</option>');
                    $.each(data, function(key, value) {
                        $('#sub_output_id').append('<option value="'+value.id+'" '+ (value.id == subOutputId ? 'selected' : '') +'>'+value.kode_sub_output+' - '+value.uraian_sub_output+'</option>');
                    });
                    if (callback) callback();
                });
            }

            // Fungsi load komponen
            function loadKomponen(subOutputId, callback) {
                if (!subOutputId) return;
                
                $('#komponen_id').prop('disabled', false);
                $.get('/pulsa-requests/get-komponen/' + subOutputId, function(data) {
                    $('#komponen_id').html('<option value="">-- Pilih Komponen --</option>');
                    $.each(data, function(key, value) {
                        $('#komponen_id').append('<option value="'+value.id+'" '+ (value.id == komponenId ? 'selected' : '') +'>'+value.kode_komponen+' - '+value.uraian_komponen+'</option>');
                    });
                    if (callback) callback();
                });
            }

            // Fungsi load sub komponen
            function loadSubKomponen(komponenId, callback) {
                if (!komponenId) return;
                
                $('#sub_komponen_id').prop('disabled', false);
                $.get('/pulsa-requests/get-sub-komponen/' + komponenId, function(data) {
                    $('#sub_komponen_id').html('<option value="">-- Pilih Sub Komponen --</option>');
                    $.each(data, function(key, value) {
                        $('#sub_komponen_id').append('<option value="'+value.id+'" '+ (value.id == subKomponenId ? 'selected' : '') +'>'+value.kode_sub_komponen+' - '+value.uraian_sub_komponen+'</option>');
                    });
                    if (callback) callback();
                });
            }

            // Fungsi load akun
            function loadAkun(subKomponenId, callback) {
                if (!subKomponenId) return;
                
                $('#akun_id').prop('disabled', false);
                $.get('/pulsa-requests/get-akun/' + subKomponenId, function(data) {
                    $('#akun_id').html('<option value="">-- Pilih Akun --</option>');
                    $.each(data, function(key, value) {
                        $('#akun_id').append('<option value="'+value.id+'" '+ (value.id == akunId ? 'selected' : '') +'>'+value.kode_akun+' - '+value.uraian_akun+'</option>');
                    });
                    if (callback) callback();
                });
            }

            // Fungsi load detil
            function loadDetil(akunId) {
                if (!akunId) return;
                
                $('#detil_id').prop('disabled', false);
                $.get('/pulsa-requests/get-detil/' + akunId, function(data) {
                    $('#detil_id').html('<option value="">-- Pilih Detil --</option>');
                    $.each(data, function(key, value) {
                        $('#detil_id').append('<option value="'+value.id+'" '+ (value.id == detilId ? 'selected' : '') +'>'+value.uraian_detil+'</option>');
                    });
                });
            }

            // Cascade dropdown AJAX - Program change
            $('#program_id').change(function() {
                programId = $(this).val();
                kegiatanId = null;
                outputId = null;
                subOutputId = null;
                komponenId = null;
                subKomponenId = null;
                akunId = null;
                detilId = null;
                
                if (programId) {
                    loadKegiatan(programId);
                } else {
                    resetDependentFields('#program_id');
                }
            });

            // Cascade untuk kegiatan
            $('#kegiatan_id').change(function() {
                kegiatanId = $(this).val();
                outputId = null;
                subOutputId = null;
                komponenId = null;
                subKomponenId = null;
                akunId = null;
                detilId = null;
                
                if (kegiatanId) {
                    loadOutput(kegiatanId);
                } else {
                    resetDependentFields('#kegiatan_id');
                }
            });

            // Cascade untuk output
            $('#output_id').change(function() {
                outputId = $(this).val();
                subOutputId = null;
                komponenId = null;
                subKomponenId = null;
                akunId = null;
                detilId = null;
                
                if (outputId) {
                    loadSubOutput(outputId);
                } else {
                    resetDependentFields('#output_id');
                }
            });

            // Cascade untuk sub output
            $('#sub_output_id').change(function() {
                subOutputId = $(this).val();
                komponenId = null;
                subKomponenId = null;
                akunId = null;
                detilId = null;
                
                if (subOutputId) {
                    loadKomponen(subOutputId);
                } else {
                    resetDependentFields('#sub_output_id');
                }
            });

            // Cascade untuk komponen
            $('#komponen_id').change(function() {
                komponenId = $(this).val();
                subKomponenId = null;
                akunId = null;
                detilId = null;
                
                if (komponenId) {
                    loadSubKomponen(komponenId);
                } else {
                    resetDependentFields('#komponen_id');
                }
            });

            // Cascade untuk sub komponen
            $('#sub_komponen_id').change(function() {
                subKomponenId = $(this).val();
                akunId = null;
                detilId = null;
                
                if (subKomponenId) {
                    loadAkun(subKomponenId);
                } else {
                    resetDependentFields('#sub_komponen_id');
                }
            });

            // Cascade untuk akun
            $('#akun_id').change(function() {
                akunId = $(this).val();
                detilId = null;
                
                if (akunId) {
                    loadDetil(akunId);
                } else {
                    $('#detil_id').prop('disabled', true).html('<option value="">-- Pilih Detil --</option>');
                }
            });

            // Fungsi reset dependent fields
            function resetDependentFields(triggerField) {
                var fieldsToReset = {
                    '#program_id': ['#kegiatan_id', '#output_id', '#sub_output_id', '#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#kegiatan_id': ['#output_id', '#sub_output_id', '#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#output_id': ['#sub_output_id', '#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#sub_output_id': ['#komponen_id', '#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#komponen_id': ['#sub_komponen_id', '#akun_id', '#detil_id'],
                    '#sub_komponen_id': ['#akun_id', '#detil_id'],
                    '#akun_id': ['#detil_id']
                };
                
                if (fieldsToReset[triggerField]) {
                    fieldsToReset[triggerField].forEach(function(fieldId) {
                        $(fieldId).prop('disabled', true).html('<option value="">-- ' + $(fieldId).prev('label').text().replace('Pilih ', '') + ' --</option>');
                    });
                }
            }

            // Hitung total nilai
            function calculateTotal() {
                var jumlah = parseInt($('#jumlah_nomor').val()) || 0;
                var nilai = parseInt($('#nilai_per_nomor').val()) || 0;
                var total = jumlah * nilai;
                
                $('#total_nilai').val(total);
                $('#display_total').text('Rp ' + total.toLocaleString('id-ID'));
            }

            $('#jumlah_nomor, #nilai_per_nomor').on('input', calculateTotal);

            // Tampilkan nama file
            $('#dokumen_pendukung').change(function() {
                var fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $('#file-name').html('<i class="fas fa-file me-1"></i>' + fileName);
                } else {
                    $('#file-name').html('');
                }
            });

            // Validasi form sebelum submit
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

            // Load data saat edit
            loadCascadeData();
            
            // Set nilai total
            setTimeout(function() {
                calculateTotal();
            }, 1000);
        });
    </script>
@endpush