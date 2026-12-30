<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::redirect('/dashboard', '/admin/overview')->name('dashboard');
    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::post('/products', [AdminDashboardController::class, 'storeProduct'])->name('products.store');
    Route::get('/{page}', [AdminDashboardController::class, 'index'])
        ->whereIn('page', ['overview', 'products', 'orders', 'customers', 'payments', 'inventory', 'reports', 'reviews'])
        ->name('page');
});

// Customer
Route::prefix('customer')->name('customer.')->middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [CustomerDashboardController::class, 'search'])->name('search');
    Route::post('/save/{action}', [CustomerDashboardController::class, 'save'])->name('save');
});

Route::post('/wishlist', [WishlistController::class, 'store'])->middleware('auth');


