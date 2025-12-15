<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StockController;


// Guest routes (only for non-logged in users)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('forgot');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])->name('forgot.submit');
});


// Auth-only routes
Route::middleware('auth')->group(function () {

    Route::get('/', [BarangController::class, 'index']);

    Route::get('/stock-history', [StockController::class, 'history'])->name('stock.history');

    Route::post('barang/{barang}/stock-in', [StockController::class, 'storeIn'])
        ->name('stock.in.store');

    Route::post('barang/{barang}/stock-out', [StockController::class, 'storeOut'])
        ->name('stock.out.store');

    Route::resource('barang', BarangController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
