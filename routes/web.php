<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;



// Redirect root ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Authentication
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang dilindungi login (Auth Middleware)
Route::middleware(['auth'])->group(function () {

    Route::get('/send-email/{to}/{id}', [\App\Http\Controllers\TransactionController::class,'sendEmail']);

    // Route untuk halaman utama/dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route untuk semua fitur CRUD (Create, Read, Update, Delete)
    Route::resource('menu', MenuController::class);
    Route::resource('members', MemberController::class);
    Route::resource('transactions', TransactionController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('promos', PromoController::class);

    // Route untuk update stok spesifik
    Route::put('/menu/{id}/update-stock', [App\Http\Controllers\MenuController::class, 'updateStock'])->name('menu.updateStock');
    Route::get('/transactions/{id}', [App\Http\Controllers\TransactionController::class, 'show'])->name('transactions.show');

});