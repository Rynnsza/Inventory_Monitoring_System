<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;

// 1. Guest Routes (Hanya untuk pengguna belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// 2. Authenticated Routes (Hanya untuk pengguna login)
Route::middleware('auth')->group(function () {
    // Logout
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Products (CRUD & Stock Adjustments)
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/adjust', [ProductController::class, 'adjustStock'])->name('products.adjust');

    // Categories (CRUD)
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // Suppliers (CRUD)
    Route::resource('suppliers', SupplierController::class)->except(['create', 'show', 'edit']);
});
