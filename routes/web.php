<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', LogoutController::class)->name('logout');
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Admin-only: User management
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Admin & Agent: Client management
    Route::resource('clients', ClientController::class)->except(['show', 'edit', 'update']);
    Route::get('clients/search', [ClientController::class, 'search'])->name('clients.search');
    Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('clients/{client}', [ClientController::class, 'update'])->name('clients.update');

    // Shared: Policy, Payment, Claim management (scoped by role in controllers)
    Route::resource('policies', PolicyController::class)->except(['show', 'edit', 'update']);
    Route::get('policies/{policy}', [PolicyController::class, 'show'])->name('policies.show');
    Route::get('policies/{policy}/edit', [PolicyController::class, 'edit'])->name('policies.edit');
    Route::put('policies/{policy}', [PolicyController::class, 'update'])->name('policies.update');
    Route::post('policies/{policy}/activate', [PolicyController::class, 'activate'])->name('policies.activate');
    Route::post('policies/{policy}/cancel', [PolicyController::class, 'cancel'])->name('policies.cancel');

    Route::resource('payments', PaymentController::class)->except(['show', 'edit', 'update']);
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');

    Route::resource('claims', ClaimController::class)->except(['show', 'edit', 'update']);
    Route::get('claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::post('claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::post('claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');
});
