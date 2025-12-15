<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KosController;
use App\Http\Controllers\AHPController; 
use App\Http\Controllers\DashboardController; // Pastikan ini diimpor

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Redirect root '/' ke halaman login (Bagus)
Route::get('/', function () {
    return redirect()->route('login');
});

// Otentikasi bawaan Laravel Breeze
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Authenticated Routes (Semua User)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    
    // --- Dashboard & Profile ---
    
    // Dashboard Utama: Pengguna harus terotentikasi dan terverifikasi
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('verified') 
        ->name('dashboard');
    
    // Profile Management (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    // --- Modul SPK (AHP/SAW) ---
    
    // Index Input Perbandingan Kriteria
    Route::get('/ahp', [AhpController::class, 'index'])->name('ahp.index');
    
    // Proses Perhitungan Bobot Kriteria & CR (POST)
    Route::post('/ahp/process', [AhpController::class, 'processComparison'])->name('ahp.process');
    
    // Tampilan Hasil Rekomendasi Ranking (GET)
    // Nama rute: ahp.result
    Route::get('/ahp/result', [AhpController::class, 'result'])->name('ahp.result'); 
});



/*
|--------------------------------------------------------------------------
| Admin Routes (Hanya Role 'admin')
|--------------------------------------------------------------------------
*/

// Rute CRUD Kos: Dilindungi oleh middleware 'auth' DAN 'admin'
Route::middleware(['auth', AdminMiddleware::class])->group(function (){
    
    // Menggunakan Resource Controller untuk Kos
    Route::resource('kos', KosController::class)->except(['create', 'show', 'edit']);
});