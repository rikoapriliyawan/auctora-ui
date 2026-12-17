<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController as C;
Route::get('/toko/checkout',[C::class,'index']);Route::post('/toko/checkout',[C::class,'store'])->middleware('throttle:10,1')->block(30,25);Route::get('/toko/checkout/selesai',[C::class,'selesai']);Route::middleware('masuk:pemilik')->group(function(){Route::get('/admin/ongkos-kirim',[C::class,'admin']);Route::post('/admin/ongkos-kirim/{id?}',[C::class,'simpan'])->whereUuid('id');Route::delete('/admin/ongkos-kirim/{id}',[C::class,'hapus'])->whereUuid('id');});
