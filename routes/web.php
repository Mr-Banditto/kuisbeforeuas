<?php

use Illuminate\Support\Facades\Route;
// Import semua controller Anda di sini
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\KontrakSewaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\DashboardController;

// Ubah rute '/' agar mengarah ke Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Rute lainnya
Route::resource('kamar', KamarController::class);
Route::resource('penyewa', PenyewaController::class);
Route::resource('kontrak', KontrakSewaController::class);
Route::resource('pembayaran', PembayaranController::class);