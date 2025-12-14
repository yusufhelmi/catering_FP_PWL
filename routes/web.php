<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PesanController; // Controller untuk Customer

// Controller Admin
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController; // Alias biar tidak bentrok

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// --- GROUP GUEST (Belum Login) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- GROUP AUTH (Sudah Login: Customer & Admin) ---
Route::middleware('auth')->group(function () {
    
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Customer (Katalog Menu)
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // --- FITUR PEMESANAN (CUSTOMER) ---
    // 1. Tampil Form
    Route::get('/pesan/{id}', [PesanController::class, 'index'])->name('pesan.index');
    // 2. Simpan ke Database
    Route::post('/pesan/{id}', [PesanController::class, 'pesanan'])->name('pesan.store');
    // 3. Lihat Riwayat
    Route::get('/riwayat-pesanan', [PesanController::class, 'riwayat'])->name('riwayat');
    // 4. Lihat Detail Pesanan (Sisi Customer)
    Route::get('/pesan/detail/{id}', [PesanController::class, 'detail'])->name('pesan.detail');


    // --- GROUP KHUSUS ADMIN ---
    // Prefix URL: /admin/...
    // Prefix Name: admin.... (contoh: admin.pesanan.index)
    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
        
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Resource untuk Kategori & Produk
        Route::resource('kategori', KategoriController::class);
        Route::resource('produk', ProdukController::class);

        // --- RUTE KELOLA PESANAN (ADMIN) ---
        
        // 1. Daftar Pesanan Masuk
        Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
        
        // 2. Detail Pesanan (Sisi Admin)
        Route::get('/pesanan/{id}', [AdminPesananController::class, 'detail'])->name('pesanan.detail');
        
        // 3. Update Status (Tombol Aksi)
        // Menggunakan PUT karena kita mengupdate data
        Route::put('/pesanan/{id}', [AdminPesananController::class, 'updateStatus'])->name('pesanan.update');
        
    });
});