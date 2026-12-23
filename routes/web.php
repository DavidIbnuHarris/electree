<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ElectreController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckRole;

// Rute Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// AREA UMUM (Bisa diakses Admin & User)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/', [ElectreController::class, 'kuesioner']);
    Route::get('/edit-kuesioner', [ElectreController::class, 'editKuesioner']);
    Route::post('/simpan-kuesioner', [ElectreController::class, 'simpanKuesioner']);
    Route::get('/hasil', [ElectreController::class, 'hasil']);
});

// ==========================================
// AREA KHUSUS ADMIN (Hanya boleh diakses Admin)
// ==========================================
Route::middleware(['auth', CheckRole::class . ':admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/', [MasterController::class, 'index']);

        // 1. Kelola Alternatif
        Route::get('/alternatif', [MasterController::class, 'halamanAlternatif']);
        Route::post('/alternatif', [MasterController::class, 'storeAlternatif']);
        Route::put('/alternatif/{id}', [MasterController::class, 'updateAlternatif']);
        Route::delete('/alternatif/{id}', [MasterController::class, 'destroyAlternatif']);

        // 2. Kelola Kriteria
        Route::get('/kriteria', [MasterController::class, 'indexKriteria']);
        Route::post('/kriteria', [MasterController::class, 'storeKriteria']);
        Route::put('/kriteria/{id}', [MasterController::class, 'updateKriteria']);
        Route::delete('/kriteria/{id}', [MasterController::class, 'destroyKriteria']);

        // 3. Kelola Skala
        Route::post('/skala', [MasterController::class, 'storeSkala']);
        Route::put('/skala/{id}', [MasterController::class, 'updateSkala']);
        Route::delete('/skala/{id}', [MasterController::class, 'destroySkala']);

        // 4. Kelola Data Kuesioner (Panduan & Pertanyaan)
        Route::get('/data-kuesioner', [MasterController::class, 'indexKuesioner']);
        Route::post('/panduan', [MasterController::class, 'storePanduan']);
        Route::put('/panduan/{id}', [MasterController::class, 'updatePanduan']);
        Route::delete('/panduan/{id}', [MasterController::class, 'destroyPanduan']);
        Route::post('/pertanyaan', [MasterController::class, 'storePertanyaan']);
        Route::put('/pertanyaan/{id}', [MasterController::class, 'updatePertanyaan']);
        Route::delete('/pertanyaan/{id}', [MasterController::class, 'destroyPertanyaan']);

        // 5. Kelola Data Responden & Detail Perhitungan Pribadi
        Route::get('/responden', [MasterController::class, 'indexResponden']);
        Route::get('/responden/detail', [MasterController::class, 'detailResponden']);
        Route::delete('/responden', [MasterController::class, 'destroyResponden']);

        // Redirect otomatis jika URL lama /admin/perhitungan diakses
        Route::get('/perhitungan', function () {
            return redirect('/admin/responden');
        });

        // 6. Pengaturan Sistem (Akun Admin & User)
        Route::get('/pengaturan', [MasterController::class, 'pengaturan']);
        Route::put('/pengaturan/{id}', [MasterController::class, 'updateAkun']);
        Route::post('/pengaturan/tambah-user', [MasterController::class, 'storeUser']);
    });
});