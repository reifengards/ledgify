<?php

use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// 1. Route untuk Halaman Dashboard Utama
Route::get('/', [TransaksiController::class, 'dashboard']);

// 2. Route untuk Halaman Riwayat Transaksi
Route::get('/riwayat', [TransaksiController::class, 'riwayat']);

// 3. Route untuk Menampilkan Form Input Keuangan
Route::get('/input-transaksi-rahasia', [TransaksiController::class, 'create']);

// 4. Route untuk Memproses Simpan Data dari Form (Method POST)
Route::post('/input-transaksi-rahasia', [TransaksiController::class, 'store']);