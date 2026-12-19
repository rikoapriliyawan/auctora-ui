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

    return redirect()->route($pengguna['role'] === 'pemilik' ? 'admin.dasbor' : 'pos.baru');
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

// Admin pemilik
Route::middleware('masuk:pemilik')->prefix('admin')->name('admin.')->group(function () {
    $pes = \App\Http\Controllers\AdminPesananController::class;
    $prd = \App\Http\Controllers\AdminProdukController::class;
    $pen = \App\Http\Controllers\AdminPengaturanController::class;

    Route::get('/', fn () => redirect()->route('admin.dasbor'))->name('beranda');

    Route::get('/pesanan', [$pes, 'index'])->name('pesanan');
    Route::post('/pesanan/{id}/status', [$pes, 'status'])->whereUuid('id')->name('pesanan.status');

    Route::get('/produk', [$prd, 'index'])->name('produk');
    Route::get('/produk/baru', [$prd, 'baru'])->name('produk.baru');
    Route::post('/produk', [$prd, 'simpan'])->name('produk.simpan');
    Route::get('/produk/{id}/ubah', [$prd, 'ubah'])->whereUuid('id')->name('produk.ubah');
    Route::post('/produk/{id}', [$prd, 'perbarui'])->whereUuid('id')->name('produk.perbarui');
    Route::delete('/produk/{id}', [$prd, 'hapus'])->whereUuid('id')->name('produk.hapus');

    Route::get('/kategori', [$prd, 'kategori'])->name('kategori');
    Route::post('/kategori', [$prd, 'kategoriSimpan'])->name('kategori.simpan');
    Route::post('/kategori/{id}', [$prd, 'kategoriPerbarui'])->whereUuid('id')->name('kategori.perbarui');
    Route::delete('/kategori/{id}', [$prd, 'kategoriHapus'])->whereUuid('id')->name('kategori.hapus');

    Route::get('/tarif', [$pen, 'tarif'])->name('tarif');
    Route::post('/tarif', [$pen, 'tarifSimpan'])->name('tarif.simpan');
    Route::delete('/tarif/{id}', [$pen, 'tarifHapus'])->whereUuid('id')->name('tarif.hapus');

    Route::get('/rekening', [$pen, 'rekening'])->name('rekening');
    Route::post('/rekening', [$pen, 'rekeningSimpan'])->name('rekening.simpan');
    Route::post('/rekening/{id}', [$pen, 'rekeningPerbarui'])->whereUuid('id')->name('rekening.perbarui');
    Route::delete('/rekening/{id}', [$pen, 'rekeningHapus'])->whereUuid('id')->name('rekening.hapus');
});

// Halaman toko (publik) dan editor halaman (pemilik)
Route::get('/tentang-kami', [\App\Http\Controllers\HalamanController::class, 'tampil'])->defaults('slug', 'tentang-kami')->name('tentang');
Route::get('/cara-belanja', [\App\Http\Controllers\HalamanController::class, 'tampil'])->defaults('slug', 'cara-belanja')->name('cara');
Route::middleware('masuk:pemilik')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/halaman/{slug}', [\App\Http\Controllers\AdminHalamanController::class, 'form'])->whereIn('slug', ['tentang-kami', 'cara-belanja'])->name('halaman');
    Route::post('/halaman/{slug}', [\App\Http\Controllers\AdminHalamanController::class, 'simpan'])->whereIn('slug', ['tentang-kami', 'cara-belanja'])->name('halaman.simpan');
});

// Galeri foto produk (pemilik)
Route::middleware('masuk:pemilik')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/produk/{id}/galeri', [\App\Http\Controllers\AdminGaleriController::class, 'simpan'])->whereUuid('id')->name('galeri.simpan');
    Route::delete('/produk/{id}/galeri/{gid}', [\App\Http\Controllers\AdminGaleriController::class, 'hapus'])->whereUuid(['id', 'gid'])->name('galeri.hapus');
});

// Dasbor admin dan urutan foto produk (pemilik)
Route::middleware('masuk:pemilik')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dasbor', [\App\Http\Controllers\AdminDasborController::class, 'index'])->name('dasbor');
    Route::post('/produk/{id}/galeri/{gid}/pindah', [\App\Http\Controllers\AdminGaleriController::class, 'pindah'])->whereUuid(['id', 'gid'])->name('galeri.pindah');
});

// Halaman detail produk (publik)
Route::get('/produk/{id}', [\App\Http\Controllers\TokoController::class, 'detail'])->whereUuid('id')->name('produk');
