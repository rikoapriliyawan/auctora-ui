<?php
use App\Http\Controllers\TokoController as T;
use Illuminate\Support\Facades\Route;
Route::get('/toko',[T::class,'index']);
Route::get('/toko/gambar/{id}',[T::class,'gambar'])->whereUuid('id')->middleware('throttle:120,1');
Route::get('/toko/cart',[T::class,'cart']);
Route::post('/toko/cart',[T::class,'ubah'])->middleware('throttle:60,1');
Route::get('/toko/info/{slug}',[T::class,'halaman']);
Route::middleware('masuk:pemilik')->group(function(){Route::get('/admin',[T::class,'admin']);Route::post('/admin/katalog/{aksi}/{id?}',[T::class,'simpan'])->whereUuid('id');});
