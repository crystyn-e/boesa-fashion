<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===== HALAMAN PUBLIK (SEMUA ORANG BISA AKSES) =====
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.detail');

Route::view('/tentang', 'tentang')->name('tentang');
Route::view('/cara-sewa', 'cara-sewa')->name('cara-sewa');
Route::view('/kontak', 'kontak')->name('kontak');

// ===== ROUTE UNTUK ADMIN (PEMILIK) - TANPA MIDDLEWARE CHECKROLE =====
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ===== MANAJEMEN STAFF (KARYAWAN) =====
    Route::resource('staff', StaffController::class)->except(['show']);

    // ===== MANAJEMEN KATEGORI =====
    Route::resource('kategori', KategoriController::class);

    // ===== MANAJEMEN BARANG =====
    Route::resource('barang', BarangController::class);

    // ===== MANAJEMEN PELANGGAN =====
    Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/', [PenggunaController::class, 'index'])->name('index');
        Route::get('/{id}', [PenggunaController::class, 'show'])->name('show');
        Route::delete('/{id}', [PenggunaController::class, 'destroy'])->name('destroy');
    });

    // ===== MANAJEMEN TRANSAKSI =====
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [TransaksiController::class, 'index'])->name('index');
        Route::get('/{id}', [TransaksiController::class, 'show'])->name('show');
    });
});

// ===== ROUTE UNTUK STAFF (KARYAWAN) - TANPA MIDDLEWARE CHECKROLE =====
Route::middleware(['auth'])->prefix('staff')->name('staff.')->group(function () {

    // Dashboard Staff
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');

    // Transaksi
    Route::get('/transaksi', function () {
        return view('staff.transaksi');
    })->name('transaksi');

    // Pengembalian
    Route::get('/pengembalian', function () {
        return view('staff.pengembalian');
    })->name('pengembalian');
});

// ===== PROFILE ROUTES (HANYA USER LOGIN) =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== AUTH ROUTES (TANPA REGISTER) =====
require __DIR__ . '/auth.php';
