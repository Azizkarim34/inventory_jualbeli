<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User - Pembelian
    Route::resource('purchases', PurchaseController::class)->only(['index', 'show', 'create', 'store']);

    // Products - Semua user bisa lihat, admin bisa kelola
    Route::resource('products', ProductController::class);

    // Admin Only
    Route::middleware('admin')->group(function () {
        Route::resource('stock-in', StockInController::class);
        Route::resource('stock-out', StockOutController::class);
        Route::resource('reports', ReportController::class)->only(['index', 'show']);
    });
});

require __DIR__.'/auth.php';
