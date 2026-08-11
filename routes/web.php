<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;

// Halaman POS & Checkout
Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/checkout', [PosController::class, 'store'])->name('pos.store');

// Halaman List Penjualan
Route::get('/sales', [PosController::class, 'sales'])->name('pos.sales');

// Halaman Laporan (Komisi & Uang Masuk)
Route::get('/report', [PosController::class, 'report'])->name('pos.report');

// Hapus Transaksi
Route::delete('/sales/{id}', [PosController::class, 'destroy'])->name('pos.destroy');

// Tambah Master Data Jasa & Sparepart
Route::post('/services', [PosController::class, 'storeService'])->name('pos.storeService');
Route::post('/spareparts', [PosController::class, 'storeSparepart'])->name('pos.storeSparepart');