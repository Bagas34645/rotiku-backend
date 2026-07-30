<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

// Public routes (pelanggan) — throttled to 5 attempts/minute per IP to deter brute force.
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (require Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profil', [AuthController::class, 'profile']);
    Route::put('/profil', [AuthController::class, 'updateProfile']);

    Route::get('/produk', [ProductController::class, 'index']);
    Route::get('/produk/{id}', [ProductController::class, 'show']);

    Route::post('/pesanan', [OrderController::class, 'store']);
    Route::get('/pesanan/riwayat', [OrderController::class, 'riwayat']);

    Route::get('/chat/messages', [ChatController::class, 'index']);
    Route::post('/chat/messages', [ChatController::class, 'store']);

    // Terdaftar di sini (bukan lewat `channels:` di bootstrap/app.php) supaya
    // otorisasi private channel untuk aplikasi mobile pakai guard Sanctum,
    // bukan guard "web" punya dashboard admin. Hasil akhir: POST
    // /api/broadcasting/auth, otorisasi tetap didefinisikan sekali di
    // routes/channels.php terlepas dari lewat route mana request masuk.
    //
    // PENTING: middleware harus di-override eksplisit ke [] — kalau
    // Broadcast::routes() dipanggil tanpa argumen, Laravel diam-diam
    // menambahkan default 'middleware' => ['web'] di ATAS grup
    // auth:sanctum di luar ini, sehingga route ini kebocoran ke guard
    // session juga (celah keamanan: percobaan menonton channel pelanggan
    // lain sempat lolos 200 gara-gara ini, sebelum diperbaiki di sini).
    Broadcast::routes(['middleware' => []]);
});
