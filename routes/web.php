<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboard; 
use App\Http\Controllers\ProfilWebsiteController;
// ← Pastikan ini ada jika pakai UserDashboard

// Halaman Awal
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin & Umum (dengan auth)
Route::middleware('auth')->group(function () {
    // ✅ Tambahkan route profil ke dalam grup ini
      Route::get('/pengaturan/profil', [ProfilWebsiteController::class, 'index'])->name('profil.website');
    Route::post('/pengaturan/profil', [ProfilWebsiteController::class, 'update'])->name('profil.website.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('pelanggan', PelangganController::class);
    Route::resource('layanan', LayananController::class);
    Route::resource('transaksi', TransaksiController::class);

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/cetak', [LaporanController::class, 'cetak'])->name('cetak');
    });
});

// User Routes (role:user)
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');

    // Tambahkan route lainnya nanti...
    // Route::resource('transaksi', UserTransaksi::class);
});
