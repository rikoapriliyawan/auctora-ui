<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengirimanController as C;

Route::get('/toko/lacak',[C::class,'form'])->name('toko.lacak');
Route::post('/toko/lacak',[C::class,'lacak'])->middleware('throttle:10,1')->name('toko.lacak.proses');
Route::middleware('masuk:pemilik')->group(function () {
    Route::get('/admin/pengiriman',[C::class,'index'])->name('pengiriman.index');
    Route::get('/admin/pengiriman/{id}',[C::class,'show'])->whereUuid('id')->name('pengiriman.show');
    Route::post('/admin/pengiriman/{id}',[C::class,'update'])->whereUuid('id')->name('pengiriman.update');
});
