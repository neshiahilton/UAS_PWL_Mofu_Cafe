<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);

// Pastikan User Login dulu (pakai Sanctum Token)
Route::middleware('auth:sanctum')->group(function () {
    
// === MEMBER ENDPOINTS ===
Route::get('/members', [MemberController::class, 'index']);        // List Member
Route::get('/members/{phone}', [MemberController::class, 'show']); // Cek Member by HP
Route::post('/members', [MemberController::class, 'store']);       // Daftar Member Baru

// === TRANSACTION & POS ENDPOINTS ===
Route::get('/menus', [MenuController::class, 'index']);          // List Menu
Route::get('/transactions', [TransactionController::class, 'index']);    // Riwayat Transaksi
Route::get('/transactions/{id}', [TransactionController::class, 'show']);// Detail Struk
Route::post('/transactions', [TransactionController::class, 'store']);   // Bayar / Checkout
});