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

    return redirect()->route($pengguna['role'] === 'pemilik' ? 'transaksi.index' : 'pos.baru');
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

// Toko publik (tanpa login) + keranjang AJAX
Route::get('/toko', [\App\Http\Controllers\TokoController::class, 'index'])->name('toko');
Route::get('/keranjang', [\App\Http\Controllers\KeranjangController::class, 'index'])->name('keranjang');
Route::get('/keranjang/ringkas', [\App\Http\Controllers\KeranjangController::class, 'ringkas'])->name('keranjang.ringkas');
Route::post('/keranjang', [\App\Http\Controllers\KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/{kunci}', [\App\Http\Controllers\KeranjangController::class, 'ubah'])->whereUuid('kunci')->name('keranjang.ubah');
Route::delete('/keranjang/{kunci}', [\App\Http\Controllers\KeranjangController::class, 'hapus'])->whereUuid('kunci')->name('keranjang.hapus');

// Checkout dan lacak pesanan (publik)
Route::get('/checkout', [\App\Http\Controllers\CheckoutController::class, 'form'])->name('checkout');
Route::get('/checkout/ongkir', [\App\Http\Controllers\CheckoutController::class, 'ongkir'])->name('checkout.ongkir');
Route::post('/checkout', [\App\Http\Controllers\CheckoutController::class, 'simpan'])->name('checkout.simpan');
Route::get('/checkout/selesai/{kode}', [\App\Http\Controllers\CheckoutController::class, 'selesai'])->where('kode', '[A-Za-z0-9-]+')->name('checkout.selesai');
Route::get('/lacak', [\App\Http\Controllers\LacakController::class, 'index'])->name('lacak');

// Midtrans (publik, diverifikasi lewat sesi pesanan terakhir)
Route::post('/checkout/midtrans/token', [\App\Http\Controllers\MidtransController::class, 'token'])->name('midtrans.token');
Route::post('/checkout/midtrans/sinkron', [\App\Http\Controllers\MidtransController::class, 'sinkron'])->name('midtrans.sinkron');
