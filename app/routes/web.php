<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;

// ── Redirect root to dashboard or login ─────────────────────────────────────
Route::get('/', fn () => redirect()->route('dashboard'));

// ── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Authenticated routes ──────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modules — to be built in next phases
    // Route::resource('products',    ProductController::class);
    // Route::resource('sales',       SaleController::class);
    // Route::resource('customers',   CustomerController::class);
    // Route::resource('loans',       LoanController::class);
    // Route::resource('subscribers', SubscriberController::class);
    // Route::resource('repairs',     RepairJobController::class);
    // Route::resource('users',       UserController::class);
});
