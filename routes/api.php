<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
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
});
