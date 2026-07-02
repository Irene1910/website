<?php

use App\Http\Controllers\DetailPesanan;
use App\Http\Controllers\ListPesananController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MenuController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DashboardController;






Route::get('/', function () {
    return view('welcome');
});


Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/menu/store', [MenuController::class, 'store'])->name('menu.store');


Route::get('/harga', [HargaController::class, 'index'])->name('harga.index');
Route::put('/harga/update', [HargaController::class, 'update'])->name('harga.update');
Route::get('/harga/history', [HargaController::class, 'history_harga'])->name('history.harga');



Route::get('/stok/riwayat', [StokController::class, 'riwayat_stok'])->name('stok.riwayat');
Route::get('/stok', [StokController::class, 'index']);
Route::put('/stok/update', [StokController::class, 'update'])->name('stok.update');


Route::get('/pesanan', [PesananController::class, 'index']);
Route::post('/pesanan/store', [PesananController::class, 'store'])->name('pesanan.store');


Route::get('/list_pesanan', [ListPesananController::class, 'index'])->name('list_pesanan.index');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::get('/detail_pesanan', [DetailPesanan::class, 'index'])->name('detail_pesanan.index');