<?php

use App\Http\Controllers\Dashboard\KasirDashboardController;
use App\Http\Controllers\SuperAdmin\POSController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', KasirDashboardController::class)->name('dashboard');
    Route::get('pos', [POSController::class, 'index'])
        ->name('pos.index');
    Route::get('pos/search', [POSController::class, 'search'])
        ->name('pos.search');
    Route::get('pos/create', [POSController::class, 'create'])
        ->name('pos.create');
    Route::post('pos/checkout', [POSController::class, 'checkout'])
        ->name('pos.checkout');
    Route::post('pos/scan', [POSController::class, 'scan'])
        ->name('pos.scan');
    Route::get('pos/history', [POSController::class, 'history'])
        ->name('pos.history');
    Route::get('pos/receipt/{sale}', [POSController::class, 'receipt'])
        ->name('pos.receipt');
});