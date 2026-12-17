<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransferController as C;
Route::get('/toko/pembayaran',[C::class,'index']);
Route::post('/toko/pembayaran',[C::class,'pilih'])->middleware('throttle:10,1')->block(30,25);
Route::middleware('masuk:pemilik')->group(function(){Route::get('/admin/rekening-bank',[C::class,'admin']);Route::post('/admin/rekening-bank/{id?}',[C::class,'simpan'])->whereUuid('id');Route::delete('/admin/rekening-bank/{id}',[C::class,'nonaktif'])->whereUuid('id');Route::post('/transaksi/{id}/transfer',[C::class,'buatAdmin'])->whereUuid('id');Route::post('/transaksi/{id}/batal',[C::class,'batal'])->whereUuid('id');});
