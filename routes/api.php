<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PesananController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- ROUTE PUBLIK (Bisa diakses tanpa login) ---
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/motors', [MotorController::class, 'index']); 
Route::get('/motors/{id}', [MotorController::class, 'show']);

// --- ROUTE TERPROTEKSI (Wajib menggunakan Token/Sanctum) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // 1. Autentikasi & Profil
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // 2. Fitur Pesanan untuk User (Pelanggan)
    Route::prefix('pesanan')->group(function () {
        Route::post('/', [OrderController::class, 'store']);      // Buat pesanan baru
        Route::get('/', [OrderController::class, 'indexUser']);   // Lihat daftar pesanan saya
        Route::get('/{id}', [PesananController::class, 'show']);  // Lihat detail pesanan (untuk Print/PDF)
    });

    // 3. Fitur Khusus Admin
    Route::prefix('admin')->group(function () {
        // Kelola Unit Motor & Stok Fisik
        Route::post('/motors', [MotorController::class, 'store']);
        Route::put('/motors/{id}', [MotorController::class, 'update']);
        Route::delete('/motors/{id}', [MotorController::class, 'destroy']);
        Route::put('/motors/{id}/tambah-stok', [MotorController::class, 'updateStok']);
        
        // Kelola Pesanan Masuk & Status Transaksi
        Route::get('/orders', [PesananController::class, 'index']); 
        Route::put('/orders/{id}/status', [PesananController::class, 'updateStatus']);
        
        // Laporan Penjualan & Stok
        Route::get('/stok-penjualan', [MotorController::class, 'getStokAdmin']);
    });
});