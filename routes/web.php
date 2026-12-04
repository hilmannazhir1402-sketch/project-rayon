<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\JadwalPiketController;
use App\Http\Controllers\KasRayonController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PsController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\SaranMasukanController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Khusus Admin Guru: data master dan pengelolaan PS.
    Route::middleware('role:guru')->group(function (): void {
        Route::resource('rayons', RayonController::class);
        Route::resource('ps', PsController::class)->except(['show'])->parameters(['ps' => 'ps']);
    });

    // Admin Guru & PS: pengelolaan siswa, kehadiran, piket, pengumuman,
    // log audit, penyuntingan kas, dan ekspor PDF.
    Route::middleware('role:guru,ps')->group(function (): void {
        Route::resource('students', StudentController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('kehadirans', KehadiranController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('jadwal-pikets', JadwalPiketController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('kas-rayons', KasRayonController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('pengumumans', PengumumanController::class)->except(['index', 'show']);

        Route::prefix('exports')->name('exports.')->group(function (): void {
            Route::get('/students/pdf', [ExportController::class, 'studentsPdf'])->name('students.pdf');
            Route::get('/kehadirans/pdf', [ExportController::class, 'kehadiransPdf'])->name('kehadirans.pdf');
            Route::get('/kehadirans/recap/pdf', [ExportController::class, 'kehadiransRecapPdf'])->name('kehadirans.recap.pdf');
            Route::get('/kas-rayons/pdf', [ExportController::class, 'kasRayonsPdf'])->name('kas-rayons.pdf');
            Route::get('/jadwal-pikets/pdf', [ExportController::class, 'jadwalPiketsPdf'])->name('jadwal-pikets.pdf');
        });
    });

    Route::middleware('role:guru')->group(function (): void {
        Route::get('/audit-logs', AuditLogController::class)->name('audit-logs.index');
    });

    // Admin Guru, PS, dan Admin Siswa: mencatat kas dan menandai kehadiran piket.
    Route::middleware('role:guru,ps,ketua')->group(function (): void {
        Route::get('/kas-rayons/create', [KasRayonController::class, 'create'])->name('kas-rayons.create');
        Route::post('/kas-rayons', [KasRayonController::class, 'store'])->name('kas-rayons.store');

        Route::patch('/jadwal-pikets/{jadwalPiket}/kehadiran', [JadwalPiketController::class, 'updateKehadiran'])->name('jadwal-pikets.kehadiran');
    });

    // PS & Admin Siswa: pengelolaan dokumentasi.
    Route::middleware('role:ps,ketua')->group(function (): void {
        Route::get('/dokumentasis/create', [DokumentasiController::class, 'create'])->name('dokumentasis.create');
        Route::post('/dokumentasis', [DokumentasiController::class, 'store'])->name('dokumentasis.store');
        Route::delete('/dokumentasis/{dokumentasi}', [DokumentasiController::class, 'destroy'])->name('dokumentasis.destroy');
    });

    // Siswa: mengirim saran atau masukan.
    Route::middleware('role:siswa')->group(function (): void {
        Route::post('/saran-masukan', [SaranMasukanController::class, 'store'])->name('saran-masukan.store');
    });

    // Tampilan baca saja yang dapat diakses semua role yang sudah login.
    Route::middleware('role:guru,ps,ketua,siswa')->group(function (): void {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
        Route::get('/kehadirans', [KehadiranController::class, 'index'])->name('kehadirans.index');
        Route::get('/jadwal-pikets', [JadwalPiketController::class, 'index'])->name('jadwal-pikets.index');
        Route::get('/kas-rayons', [KasRayonController::class, 'index'])->name('kas-rayons.index');
        Route::get('/pengumumans', [PengumumanController::class, 'index'])->name('pengumumans.index');
        Route::get('/dokumentasis', [DokumentasiController::class, 'index'])->name('dokumentasis.index');
    });
});
