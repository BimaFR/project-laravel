<?php

use App\Http\Controllers\Coba;
use App\Http\Controllers\Utama;
use Illuminate\Support\Facades\Route;

Route::get('/uji', [Coba::class, 'tes']);

Route::get('/', [Utama::class, 'index']);
Route::get('/beranda', [Utama::class, 'index']);
Route::get('/informasi', [Utama::class, 'informasi']);
Route::get('/cuaca', [Utama::class, 'cuaca']);
Route::get('/data', [Utama::class, 'data']);

Route::get('/bukuRaw', [Utama::class, 'ambilBuku']);
Route::get('/bukuDetail/{kode}', [Utama::class, 'detailBuku']);
Route::get('/apicuaca', [Utama::class, 'apicuaca']);

Route::post('/tambahdata', [Utama::class, 'addData']);
Route::post('/dataUpdate', [Utama::class, 'updateData']);
Route::post('/dataHapus', [Utama::class, 'deleteData']);
Route::get('/cetak1', [Utama::class, 'cetakStatis']);
Route::get('/cetak2', [Utama::class, 'cetakBuku']);