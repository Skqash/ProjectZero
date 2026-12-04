<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RepairJobController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\UserController;

// Redirect root → dashboard
Route::get('/', fn () => redirect()->route('dashboard'));

// ── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/dashboard',  [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics',  [AnalyticsController::class,  'index'])->name('analytics');

    // Products & Inventory
    Route::get('/products',  [ProductController::class,  'index'])->name('products.index');

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

    // Repairs
    Route::get('/repairs',   [RepairJobController::class,'index'])->name('repairs.index');

    // Loans
    Route::get('/loans',     [LoanController::class,     'index'])->name('loans.index');

    // Subscribers
    Route::get('/subscribers',[SubscriberController::class,'index'])->name('subscribers.index');

    // Users (admin/manager only)
    Route::get('/users',     [UserController::class,     'index'])->name('users.index');
});
