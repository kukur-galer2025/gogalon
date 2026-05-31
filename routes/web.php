<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CostController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\UserController;

// Redirect root to login
Route::get('/', fn() => redirect()->route('login'));

// Guest-only routes (login page)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // ── Semua role bisa akses ─────────────────────────────────────────────
    Route::resource('sales', SaleController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('supplies', SupplyController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('customers', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);

    // ── Pemilik & Admin only ──────────────────────────────────────────────
    Route::middleware('role:admin,pemilik')->group(function () {
        Route::resource('costs', CostController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('assets', AssetController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('categories', App\Http\Controllers\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');
        Route::get('histories', [HistoryController::class, 'index'])->name('histories.index');
    });

    // ── Admin only ────────────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
    });
});
