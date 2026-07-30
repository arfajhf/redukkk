<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect('/login');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/admin', 'dashboard.admin', ['active' => 'dashboard'])->name('admin.dashboard');
// Route::view('/admin/produk', 'admin.produk', ['active' => 'produk'])->name('admin.produk');
Route::view('/admin/rekomendasi', 'admin.rekomendasi', ['active' => 'rekomendasi'])->name('admin.rekomendasi');
Route::view('/admin/pengguna', 'admin.pengguna', ['active' => 'pengguna'])->name('admin.pengguna');
Route::view('/admin/laporan', 'admin.laporan', ['active' => 'laporan'])->name('admin.laporan');
Route::view('/pengguna', 'dashboard.pengguna')->name('pengguna.dashboard');


Route::get('/admin', [HomeController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/produk', [ProdukController::class, 'produk'])->name('admin.produk');
Route::get('/admin/rekomendasi', [RekomendasiController::class, 'index'])->name('admin.rekomendasi');
Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
