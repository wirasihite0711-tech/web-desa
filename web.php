<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\PelayananSuratController;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/', [AdminAuthController::class, 'login']);
Route::post('/login', [AdminAuthController::class, 'prosesLogin']);
Route::get('/dashboard', [AdminAuthController::class, 'dashboard']);
Route::get('/logout', [AdminAuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| Penduduk
|--------------------------------------------------------------------------
*/

Route::get('/penduduk', [PendudukController::class, 'index']);
Route::get('/penduduk/create', [PendudukController::class, 'create']);
Route::post('/penduduk/store', [PendudukController::class, 'store']);
Route::get('/penduduk/edit/{id}', [PendudukController::class, 'edit']);
Route::post('/penduduk/update/{id}', [PendudukController::class, 'update']);
Route::get('/penduduk/delete/{id}', [PendudukController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Pelayanan Surat
|--------------------------------------------------------------------------
*/

Route::get('/pelayanan-surat', [PelayananSuratController::class, 'index']);
Route::get('/pelayanan-surat/create', [PelayananSuratController::class, 'create']);
Route::post('/pelayanan-surat/store', [PelayananSuratController::class, 'store']);
Route::get('/pelayanan-surat/edit/{id}', [PelayananSuratController::class, 'edit']);
Route::post('/pelayanan-surat/update/{id}', [PelayananSuratController::class, 'update']);
Route::get('/pelayanan-surat/delete/{id}', [PelayananSuratController::class, 'destroy']);
Route::get('/pelayanan-surat/show/{id}', [PelayananSuratController::class, 'show']);
Route::get('/pelayanan-surat/cetak/{id}', [PelayananSuratController::class, 'cetak']);

/*
|--------------------------------------------------------------------------
| Menu Tambahan
|--------------------------------------------------------------------------
*/

// Pengajuan Surat
Route::get('/pengajuan-surat', function () {
    return view('pengajuan-surat');
});

// Aparat Desa
Route::get('/aparat-desa', function () {
    return view('aparat-desa');
});

// Informasi Desa
Route::get('/informasi-desa', function () {
    return view('informasi-desa');
});

// Galeri Desa
Route::get('/galeri-desa', function () {
    return view('galeri-desa');
});

// Laporan
Route::get('/laporan', function () {
    return view('laporan');
});