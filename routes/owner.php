<?php

use App\Http\Controllers\Dashboard\OwnerDashboardController;
use App\Http\Controllers\Owner\SalesReportController;
use App\Http\Controllers\SuperAdmin\InventoryController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', OwnerDashboardController::class)->name('dashboard');
    Route::get('/reports/sales', [SalesReportController::class, 'index'])->name('reports.sales');
    
    Route::resource('inventories', InventoryController::class)->only(['index']);
            Route::get('inventories/create', [InventoryController::class, 'create'])
            ->name('inventories.create');

        Route::post('inventories/store', [InventoryController::class, 'store'])
            ->name('inventories.store');
});
