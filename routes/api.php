<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Pastikan User Login dulu (pakai Sanctum Token)
Route::middleware('auth:sanctum')->group(function () {
    // === MEMBER ENDPOINTS ===
    Route::get('/members', [MemberController::class, 'index']);  
    Route::get('/members/search', [MemberController::class, 'search']);      // List Member
    Route::post('/members', [MemberController::class, 'store']);       // Daftar Member Baru

    // === TRANSACTION & POS ENDPOINTS ===  // List Menu
    Route::get('/menus', [MenuController::class, 'index']);  
    Route::get('/transactions', [TransactionController::class, 'index']);    // Riwayat Transaksi
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);// Detail Struk
    Route::post('/transactions', [TransactionController::class, 'store']);   // Bayar / Checkout
});