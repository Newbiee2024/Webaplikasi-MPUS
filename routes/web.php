<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DipaController;
use App\Http\Controllers\MasterProgramController;
use App\Http\Controllers\MasterKegiatanController;
use App\Http\Controllers\MasterOutputController;
use App\Http\Controllers\MasterSubOutputController;
use App\Http\Controllers\MasterKomponenController;
use App\Http\Controllers\MasterSubKomponenController;
use App\Http\Controllers\MasterAkunController;
use App\Http\Controllers\MasterDetilController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\Admin\PbjController;
use App\Http\Controllers\PulsaRequestController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\PemesananController;
use App\Http\Controllers\UserTemplateController;

// Route untuk cek session dan cookie
Route::get('/debug-session', function() {
    echo "<h1>Debug Session & Cookies</h1>";
    
    echo "<h3>Session Data:</h3>";
    dd(session()->all());
    
    echo "<h3>Auth Status:</h3>";
    echo "Auth::check(): " . (Auth::check() ? 'true' : 'false') . "<br>";
    
    if (Auth::check()) {
        echo "User: " . Auth::user()->name . "<br>";
        echo "Role: " . Auth::user()->role . "<br>";
    }
});

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Dashboard Route
Route::middleware(['auth'])->get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');

Route::get('/admin/pemesanan/history', [PemesananController::class, 'history'])->name('admin.pemesanan.history');

// Route untuk download template penerima pulsa (untuk user)
Route::middleware(['auth'])->get('/download-template-penerima', [App\Http\Controllers\TemplateDownloadController::class, 'downloadTemplate'])
    ->name('download.template.penerima');

// ===== ROUTES UNTUK USER TEMPLATE =====
Route::middleware(['auth'])->prefix('user/templates')->name('user.templates.')->group(function () {
    Route::get('/', [UserTemplateController::class, 'index'])->name('index');
    Route::get('/latest', [UserTemplateController::class, 'getLatest'])->name('latest');
    Route::get('/{id}/download', [UserTemplateController::class, 'download'])->name('download');
});

Route::middleware(['auth'])->prefix('pulsa-requests')->name('pulsa-requests.')->group(function () {
    Route::get('/', [PulsaRequestController::class, 'index'])->name('index');
    Route::get('/create', [PulsaRequestController::class, 'create'])->name('create');
    Route::post('/', [PulsaRequestController::class, 'store'])->name('store');
    Route::get('/{id}', [PulsaRequestController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [PulsaRequestController::class, 'edit'])->name('edit');
    Route::put('/{id}', [PulsaRequestController::class, 'update'])->name('update');
    Route::delete('/{id}', [PulsaRequestController::class, 'destroy'])->name('destroy');
    
    // Approval routes
    Route::put('/{id}/user-approve', [PulsaRequestController::class, 'userApprove'])->name('user.approve');
    
    // AJAX routes untuk cascade dropdown
    Route::get('/get-kegiatan/{programId}', [PulsaRequestController::class, 'getKegiatanByProgram'])->name('get-kegiatan');
    Route::get('/get-output/{kegiatanId}', [PulsaRequestController::class, 'getOutputByKegiatan'])->name('get-output');
    Route::get('/get-sub-output/{outputId}', [PulsaRequestController::class, 'getSubOutputByOutput'])->name('get-sub-output');
    Route::get('/get-komponen/{subOutputId}', [PulsaRequestController::class, 'getKomponenBySubOutput'])->name('get-komponen');
    Route::get('/get-sub-komponen/{komponenId}', [PulsaRequestController::class, 'getSubKomponenByKomponen'])->name('get-sub-komponen');
    Route::get('/get-akun/{subKomponenId}', [PulsaRequestController::class, 'getAkunBySubKomponen'])->name('get-akun');
    Route::get('/get-detil/{akunId}', [PulsaRequestController::class, 'getDetilByAkun'])->name('get-detil');
});

// Admin Routes dengan middleware auth
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // KELOLA PENGGUNA (USERS)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });
    
    // KELOLA PBJ
    Route::prefix('pbj')->name('pbj.')->group(function () {
        Route::get('/', [PbjController::class, 'index'])->name('index');
        Route::post('/', [PbjController::class, 'store'])->name('store');
        Route::put('/{id}', [PbjController::class, 'update'])->name('update');
        Route::delete('/{id}', [PbjController::class, 'destroy'])->name('destroy');
    });
    
    // DIPA Routes
    Route::prefix('dipa')->name('dipa.')->group(function () {
        Route::get('/', [DipaController::class, 'index'])->name('index');
        Route::get('/create', [DipaController::class, 'create'])->name('create');
        Route::post('/', [DipaController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [DipaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DipaController::class, 'update'])->name('update');
        Route::delete('/{id}', [DipaController::class, 'destroy'])->name('destroy');
    });
    
    // Download Routes
    Route::prefix('download')->name('download.')->group(function () {
        Route::get('/', [DownloadController::class, 'index'])->name('index');
        Route::get('/create', [DownloadController::class, 'create'])->name('create');
        Route::post('/', [DownloadController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [DownloadController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DownloadController::class, 'update'])->name('update');
        Route::delete('/{id}', [DownloadController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle-status', [DownloadController::class, 'toggleStatus'])->name('toggle-status');
    });
    
    // TEMPLATE Routes
    Route::prefix('templates')->name('templates.')->group(function () {
        Route::get('/', [TemplateController::class, 'index'])->name('index');
        Route::get('/create', [TemplateController::class, 'create'])->name('create');
        Route::post('/', [TemplateController::class, 'store'])->name('store');
        Route::get('/{template}/edit', [TemplateController::class, 'edit'])->name('edit');
        Route::put('/{template}', [TemplateController::class, 'update'])->name('update');
        Route::delete('/{template}', [TemplateController::class, 'destroy'])->name('destroy');
        Route::get('/{template}/download', [TemplateController::class, 'download'])->name('download');
    });
    
    // Download Surat Pesanan Word
    Route::get('/pemesanan/{id}/download-surat-word', [App\Http\Controllers\Admin\DownloadSuratWordController::class, 'download'])
        ->name('pemesanan.download-surat-word');

    // Download Lampiran dengan nama dinamis
    Route::get('/pemesanan/{id}/download-lampiran-dinamis', [App\Http\Controllers\Admin\DownloadLampiranController::class, 'download'])
        ->name('pemesanan.download-lampiran-dinamis');
    
    // Download Surat Pesanan PDF dengan desain baru
    Route::get('/pemesanan/{id}/download-surat-pdf-baru', [App\Http\Controllers\Admin\DownloadSuratPdfBaruController::class, 'download'])
        ->name('pemesanan.download-surat-pdf-baru');

    // Daftar Pemesanan
    Route::prefix('pemesanan')->name('pemesanan.')->group(function () {
        Route::get('/', [PemesananController::class, 'index'])->name('index');
        Route::get('/history', [PemesananController::class, 'history'])->name('history');
        Route::get('/history-data', [PemesananController::class, 'historyData'])->name('history-data');
        Route::get('/{id}', [PemesananController::class, 'show'])->name('show');
        Route::post('/{id}/reject', [PemesananController::class, 'reject'])->name('reject');
        Route::post('/{id}/approve', [PemesananController::class, 'approve'])->name('approve');
        Route::get('/{id}/download-surat', [PemesananController::class, 'downloadSurat'])->name('download-surat');
        Route::get('/{id}/download-lampiran', [PemesananController::class, 'downloadLampiran'])->name('download-lampiran');
    });

    // Master Anggaran Routes
    Route::prefix('master-anggaran')->name('master-anggaran.')->group(function () {
        // Program Routes
        Route::get('/program', [MasterProgramController::class, 'index'])->name('program.index');
        Route::get('/program/create', [MasterProgramController::class, 'create'])->name('program.create');
        Route::post('/program', [MasterProgramController::class, 'store'])->name('program.store');
        Route::post('/program/{id}/toggle-download', [MasterProgramController::class, 'toggleDownload'])->name('program.toggle-download');
        Route::get('/program/{id}/edit', [MasterProgramController::class, 'edit'])->name('program.edit');
        Route::put('/program/{id}', [MasterProgramController::class, 'update'])->name('program.update');
        Route::delete('/program/{id}', [MasterProgramController::class, 'destroy'])->name('program.destroy');
        
        // Kegiatan Routes
        Route::get('/kegiatan', [MasterKegiatanController::class, 'index'])->name('kegiatan.index');
        Route::get('/kegiatan/create', [MasterKegiatanController::class, 'create'])->name('kegiatan.create');
        Route::post('/kegiatan', [MasterKegiatanController::class, 'store'])->name('kegiatan.store');
        Route::post('/kegiatan/{id}/toggle-download', [MasterKegiatanController::class, 'toggleDownload'])->name('kegiatan.toggle-download');
        Route::get('/kegiatan/{id}/edit', [MasterKegiatanController::class, 'edit'])->name('kegiatan.edit');
        Route::put('/kegiatan/{id}', [MasterKegiatanController::class, 'update'])->name('kegiatan.update');
        Route::delete('/kegiatan/{id}', [MasterKegiatanController::class, 'destroy'])->name('kegiatan.destroy');
        
        // Output Routes
        Route::get('/output', [MasterOutputController::class, 'index'])->name('output.index');
        Route::get('/output/create', [MasterOutputController::class, 'create'])->name('output.create');
        Route::post('/output', [MasterOutputController::class, 'store'])->name('output.store');
        Route::get('/output/{id}/edit', [MasterOutputController::class, 'edit'])->name('output.edit');
        Route::put('/output/{id}', [MasterOutputController::class, 'update'])->name('output.update');
        Route::delete('/output/{id}', [MasterOutputController::class, 'destroy'])->name('output.destroy');
        Route::get('/get-kegiatan/{programId}', [MasterOutputController::class, 'getKegiatanByProgram'])->name('output.get-kegiatan');
        
        // Sub Output Routes
        Route::get('/sub-output', [MasterSubOutputController::class, 'index'])->name('sub-output.index');
        Route::get('/sub-output/create', [MasterSubOutputController::class, 'create'])->name('sub-output.create');
        Route::post('/sub-output', [MasterSubOutputController::class, 'store'])->name('sub-output.store');
        Route::get('/sub-output/{id}/edit', [MasterSubOutputController::class, 'edit'])->name('sub-output.edit');
        Route::put('/sub-output/{id}', [MasterSubOutputController::class, 'update'])->name('sub-output.update');
        Route::delete('/sub-output/{id}', [MasterSubOutputController::class, 'destroy'])->name('sub-output.destroy');
        
        // Komponen Routes
        Route::get('/komponen', [MasterKomponenController::class, 'index'])->name('komponen.index');
        Route::get('/komponen/create', [MasterKomponenController::class, 'create'])->name('komponen.create');
        Route::post('/komponen', [MasterKomponenController::class, 'store'])->name('komponen.store');
        Route::get('/komponen/{id}/edit', [MasterKomponenController::class, 'edit'])->name('komponen.edit');
        Route::put('/komponen/{id}', [MasterKomponenController::class, 'update'])->name('komponen.update');
        Route::delete('/komponen/{id}', [MasterKomponenController::class, 'destroy'])->name('komponen.destroy');
        
        // Sub Komponen Routes
        Route::get('/sub-komponen', [MasterSubKomponenController::class, 'index'])->name('sub-komponen.index');
        Route::get('/sub-komponen/create', [MasterSubKomponenController::class, 'create'])->name('sub-komponen.create');
        Route::post('/sub-komponen', [MasterSubKomponenController::class, 'store'])->name('sub-komponen.store');
        Route::get('/sub-komponen/{id}/edit', [MasterSubKomponenController::class, 'edit'])->name('sub-komponen.edit');
        Route::put('/sub-komponen/{id}', [MasterSubKomponenController::class, 'update'])->name('sub-komponen.update');
        Route::delete('/sub-komponen/{id}', [MasterSubKomponenController::class, 'destroy'])->name('sub-komponen.destroy');
        
        // Akun Routes
        Route::get('/akun', [MasterAkunController::class, 'index'])->name('akun.index');
        Route::get('/akun/create', [MasterAkunController::class, 'create'])->name('akun.create');
        Route::post('/akun', [MasterAkunController::class, 'store'])->name('akun.store');
        Route::get('/akun/{id}/edit', [MasterAkunController::class, 'edit'])->name('akun.edit');
        Route::put('/akun/{id}', [MasterAkunController::class, 'update'])->name('akun.update');
        Route::delete('/akun/{id}', [MasterAkunController::class, 'destroy'])->name('akun.destroy');
        
        // Detil Routes
        Route::get('/detil', [MasterDetilController::class, 'index'])->name('detil.index');
        Route::get('/detil/create', [MasterDetilController::class, 'create'])->name('detil.create');
        Route::post('/detil', [MasterDetilController::class, 'store'])->name('detil.store');
        Route::get('/detil/{id}/edit', [MasterDetilController::class, 'edit'])->name('detil.edit');
        Route::put('/detil/{id}', [MasterDetilController::class, 'update'])->name('detil.update');
        Route::delete('/detil/{id}', [MasterDetilController::class, 'destroy'])->name('detil.destroy');
        
        // Cascade dropdown routes untuk Detil
        Route::get('/detil/get-kegiatan/{programId}', [MasterDetilController::class, 'getKegiatanByProgram'])->name('detil.get-kegiatan');
        Route::get('/detil/get-output/{kegiatanId}', [MasterDetilController::class, 'getOutputByKegiatan'])->name('detil.get-output');
        Route::get('/detil/get-sub-output/{outputId}', [MasterDetilController::class, 'getSubOutputByOutput'])->name('detil.get-sub-output');
        Route::get('/detil/get-komponen/{subOutputId}', [MasterDetilController::class, 'getKomponenBySubOutput'])->name('detil.get-komponen');
        Route::get('/detil/get-sub-komponen/{komponenId}', [MasterDetilController::class, 'getSubKomponenByKomponen'])->name('detil.get-sub-komponen');
        Route::get('/detil/get-akun/{subKomponenId}', [MasterDetilController::class, 'getAkunBySubKomponen'])->name('detil.get-akun');
    });
});

Route::prefix('api')->group(function () {
    Route::get('/pengajuan/{id}', [App\Http\Controllers\PulsaRequestController::class, 'apiShow']);
});

// ============= API ROUTES (MOBILE) =============
Route::prefix('api')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    // Test endpoint
    Route::get('/test', function() {
        return response()->json([
            'success' => true,
            'message' => 'API is working!',
            'timestamp' => now()->toDateTimeString()
        ]);
    });

    // Login endpoint (tanpa CSRF)
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'apiLogin']);

    // Logout (dengan auth)
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'apiLogout'])->middleware('auth');

    // Master Data endpoints
    Route::get('/programs', [App\Http\Controllers\MasterProgramController::class, 'apiIndex']);
    Route::get('/kegiatans/{programId}', [App\Http\Controllers\MasterKegiatanController::class, 'apiGetByProgram']);
    Route::get('/outputs/{kegiatanId}', [App\Http\Controllers\MasterOutputController::class, 'apiGetByKegiatan']);
    Route::get('/sub-outputs/{outputId}', [App\Http\Controllers\MasterSubOutputController::class, 'apiGetByOutput']);
    Route::get('/komponens/{subOutputId}', [App\Http\Controllers\MasterKomponenController::class, 'apiGetBySubOutput']);
    Route::get('/sub-komponens/{komponenId}', [App\Http\Controllers\MasterSubKomponenController::class, 'apiGetByKomponen']);
    Route::get('/akuns/{subKomponenId}', [App\Http\Controllers\MasterAkunController::class, 'apiGetBySubKomponen']);
    Route::get('/detils/{akunId}', [App\Http\Controllers\MasterDetilController::class, 'apiGetByAkun']);

    // Pengajuan routes (dengan auth)
    Route::middleware('auth')->group(function () {
        Route::get('/user', [App\Http\Controllers\AuthController::class, 'getUser']);
        Route::get('/dashboard/stats', [App\Http\Controllers\PulsaRequestController::class, 'apiDashboardStats']);
        Route::get('/pengajuan', [App\Http\Controllers\PulsaRequestController::class, 'apiIndex']);           // LIST
        Route::get('/pengajuan/{id}', [App\Http\Controllers\PulsaRequestController::class, 'apiShow']);        // DETAIL
        Route::post('/pengajuan', [App\Http\Controllers\PulsaRequestController::class, 'apiStore']);           // CREATE
        Route::put('/pengajuan/{id}', [App\Http\Controllers\PulsaRequestController::class, 'apiUpdate']);      // UPDATE
        Route::delete('/pengajuan/{id}', [App\Http\Controllers\PulsaRequestController::class, 'apiDestroy']);  // DELETE
        Route::post('/pengajuan/{id}/submit', [App\Http\Controllers\PulsaRequestController::class, 'apiSubmit']); // SUBMIT
    });
});