<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanPeminjamanController;
use App\Http\Controllers\PemeliharaanController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('user', UserController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('lokasi', LokasiController::class);
    Route::get('/barang/laporan', [BarangController::class, 'cetakLaporan'])->name('barang.laporan');
    Route::resource('barang', BarangController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    // Route to handle returning a borrowed item (kembalikan)
    Route::post('peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::resource('pemeliharaan', PemeliharaanController::class);
    
    // Routes Laporan Peminjaman
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('peminjaman', [LaporanPeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('peminjaman/print', [LaporanPeminjamanController::class, 'print'])->name('peminjaman.print');
        Route::post('peminjaman/{peminjaman}/approve', [LaporanPeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('peminjaman/{peminjaman}/status', [LaporanPeminjamanController::class, 'updateStatus'])->name('peminjaman.status');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
