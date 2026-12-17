<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $pengguna = session('pengguna');

    if (! $pengguna) {
        return redirect()->route('login');
    }

    return redirect()->route($pengguna['role'] === 'pemilik' ? 'admin.dashboard' : 'pos.baru');
});

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'masuk'])->name('login.proses');

Route::middleware('masuk:operator,pemilik')->group(function () {
    Route::post('/logout', [AuthController::class, 'keluar'])->name('logout');
    Route::get('/pesanan/baru', [PosController::class, 'form'])->name('pos.baru');
    Route::post('/pesanan', [PosController::class, 'simpan'])->name('pos.simpan');
});

Route::middleware('masuk:pemilik')->group(function () {
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->whereUuid('id')->name('transaksi.show');
    Route::post('/transaksi/{id}/konfirmasi', [TransaksiController::class, 'konfirmasi'])->whereUuid('id')->name('transaksi.konfirmasi');
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::post('/stok/{id}', [StokController::class, 'update'])->whereUuid('id')->name('stok.update');
});

require __DIR__.'/toko.php';

require __DIR__.'/checkout.php';

require __DIR__.'/transfer.php';

require __DIR__.'/pengiriman.php';

Route::middleware('masuk:pemilik')->get('/admin/dashboard', [\App\Http\Controllers\AdminDashboardController::class,'index'])->name('admin.dashboard');
