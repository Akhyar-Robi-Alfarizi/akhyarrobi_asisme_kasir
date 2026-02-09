<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    
    Route::get('/', function () {
        return view('home');
    });

    Route::middleware('role:kasir')->group(function () {
        Route::resource('pelanggan', PelangganController::class);
        Route::resource('penjualan', PenjualanController::class);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('produk', ProdukController::class);
    });
    
});