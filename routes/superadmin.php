<?php

use App\Http\Controllers\Dashboard\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\ProductController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\CategoryController;
use App\Http\Controllers\SuperAdmin\SupplierController;
use App\Http\Controllers\SuperAdmin\InventoryController;
use App\Http\Controllers\SuperAdmin\PurchaseController;
use App\Http\Controllers\SuperAdmin\POSController;
use App\Http\Controllers\SuperAdmin\ReportController;
use App\Http\Controllers\Dashboard\AnalyticsDashboardController;
use App\Http\Controllers\SuperAdmin\SettingController;
use App\Http\Controllers\SuperAdmin\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:super_admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        Route::get('/dashboard', SuperAdminDashboardController::class)->name('dashboard');
        Route::resource('users', UserController::class)->except(['show']);
        
        Route::get('products/export', [ProductController::class, 'export'])->name('products.export');
        Route::get('products/export-excel', [ProductController::class, 'exportExcel'])->name('products.export-excel');
        Route::post('products/import', [ProductController::class, 'import'])->name('products.import');
        
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('suppliers', SupplierController::class);

        Route::resource('inventories', InventoryController::class)->only(['index']);

        Route::get('inventories/create', [InventoryController::class, 'create'])
            ->name('inventories.create');

        Route::post('inventories/store', [InventoryController::class, 'store'])
            ->name('inventories.store');

        Route::resource('purchases', PurchaseController::class);
        Route::get('pos', [POSController::class, 'index'])
            ->name('pos.index');

        Route::post('pos/checkout', [POSController::class, 'checkout'])
            ->name('pos.checkout');

        Route::post('pos/scan', [POSController::class, 'scan'])
            ->name('pos.scan');

        Route::get('pos/search', [POSController::class, 'search'])
            ->name('pos.search');

        Route::get('pos/receipt/{sale}', [POSController::class, 'receipt'])
            ->name('pos.receipt');

        Route::get('reports/sales', [ReportController::class, 'sales'])
            ->name('reports.sales');

        Route::get('analytics', AnalyticsDashboardController::class)
            ->name('analytics');

        Route::get('settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::post('settings', [SettingController::class, 'update'])
            ->name('settings.update');

        Route::resource('activity-logs', ActivityLogController::class)
            ->only(['index']);
    });
