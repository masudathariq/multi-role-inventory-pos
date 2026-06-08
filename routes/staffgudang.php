<?php

use App\Http\Controllers\Dashboard\StaffGudangDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\InventoryController;
use App\Http\Controllers\SuperAdmin\PurchaseController;
use App\Http\Controllers\SuperAdmin\SupplierController;

Route::middleware(['auth', 'role:staff_gudang'])->prefix('staff-gudang')->name('staff-gudang.')->group(function () {
    Route::get('/dashboard', StaffGudangDashboardController::class)->name('dashboard');

    Route::resource('inventories', InventoryController::class)->only(['index']);

    Route::get('inventories/create', [InventoryController::class, 'create'])
        ->name('inventories.create');

    Route::post('inventories/store', [InventoryController::class, 'store'])
        ->name('inventories.store');

    Route::resource('purchases', PurchaseController::class);

    Route::resource('suppliers', SupplierController::class);
});
