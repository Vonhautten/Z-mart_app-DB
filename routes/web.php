<?php

use App\Http\Controllers\TopUpController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController; // Tambahkan ini

Route::get('/', function () {
    return view('auth.login'); // Ganti dengan view login Anda
});

// Auth Routes
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('home');

// Admin Routes
Route::middleware([IsAdmin::class])->group(function () {
    // Dashboard Admin (jika ingin berbeda dengan user biasa)
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    
    // CRUD Kategori
    Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [CategoryController::class, 'create'])->name('kategori.create');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit', [CategoryController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [CategoryController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])->name('kategori.destroy');

    // CRUD Produk
    Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
    Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
    Route::put('/produk/{id}', [ProductController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');

    // Manajemen Pesanan
    Route::get('/pesanan', [OrderController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('pesanan.show');
    Route::put('/pesanan/{id}/status', [OrderController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::delete('/pesanan/{id}', [OrderController::class, 'destroy'])->name('pesanan.destroy');

    // Manajemen Topup
    // web.php
    Route::post('/topup/action', [TopupController::class, 'handleAction'])->name('topup.action');
    Route::get('/topup', [TopUpController::class, 'index'])->name('topup.index');
    Route::post('/topup/approve/{id}', [TopupController::class, 'approve']);
    Route::post('/topup/reject/{id}', [TopupController::class, 'reject']);  
    Route::delete('/topup/delete/{id}', [TopupController::class, 'destroy'])->name('admin.topup.delete');

});