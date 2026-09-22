<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PulsaRequestController;
use App\Http\Controllers\MasterProgramController;
use App\Http\Controllers\MasterKegiatanController;
use App\Http\Controllers\MasterOutputController;
use App\Http\Controllers\MasterSubOutputController;
use App\Http\Controllers\MasterKomponenController;
use App\Http\Controllers\MasterSubKomponenController;
use App\Http\Controllers\MasterAkunController;
use App\Http\Controllers\MasterDetilController;

// Test endpoint (public)
Route::get('/test', function() {
    return response()->json([
        'success' => true,
        'message' => 'API is working!',
        'timestamp' => now()->toDateTimeString()
    ]);
});

// Login endpoint (public)
Route::post('/login', [AuthController::class, 'apiLogin']);

// ============ MASTER DATA ENDPOINTS (bisa public atau pakai auth) ============
Route::get('/programs', [MasterProgramController::class, 'apiIndex']);
Route::get('/kegiatans/{programId}', [MasterKegiatanController::class, 'apiGetByProgram']);
Route::get('/outputs/{kegiatanId}', [MasterOutputController::class, 'apiGetByKegiatan']);
Route::get('/sub-outputs/{outputId}', [MasterSubOutputController::class, 'apiGetByOutput']);
Route::get('/komponens/{subOutputId}', [MasterKomponenController::class, 'apiGetBySubOutput']);
Route::get('/sub-komponens/{komponenId}', [MasterSubKomponenController::class, 'apiGetByKomponen']);
Route::get('/akuns/{subKomponenId}', [MasterAkunController::class, 'apiGetBySubKomponen']);
Route::get('/detils/{akunId}', [MasterDetilController::class, 'apiGetByAkun']);

// ============ PROTECTED ROUTES (pakai auth:sanctum) ============
Route::middleware('auth:sanctum')->group(function () {
    // User
    Route::get('/user', [AuthController::class, 'getUser']);
    Route::post('/logout', [AuthController::class, 'apiLogout']);
    
    // Dashboard
    Route::get('/dashboard/stats', [PulsaRequestController::class, 'apiDashboardStats']);
    
    // Pengajuan
    Route::get('/pengajuan', [PulsaRequestController::class, 'apiIndex']);
    Route::get('/pengajuan/{id}', [PulsaRequestController::class, 'apiShow']);
    Route::post('/pengajuan', [PulsaRequestController::class, 'apiStore']);
    Route::put('/pengajuan/{id}', [PulsaRequestController::class, 'apiUpdate']);
    Route::delete('/pengajuan/{id}', [PulsaRequestController::class, 'apiDestroy']);
    Route::post('/pengajuan/{id}/submit', [PulsaRequestController::class, 'apiSubmit']);
    
    // Template
    Route::get('/templates/latest', [App\Http\Controllers\Admin\TemplateController::class, 'getLatestTemplate']);
    Route::get('/templates/{id}/download', [App\Http\Controllers\Admin\TemplateController::class, 'userDownload']);
    
    // Upload dokumen
    Route::post('/pengajuan/upload-dokumen', [PulsaRequestController::class, 'apiUploadDokumen']);
});