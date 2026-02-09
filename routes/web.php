<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Maintenance\UserController;
use App\Http\Controllers\Maintenance\CategoryController;
use App\Http\Controllers\Maintenance\ProductController;
use App\Http\Controllers\Maintenance\SupplierController;
use App\Http\Controllers\Maintenance\DiscountVatController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Routes accessible by both Admin and Staff
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    
    // FIX: Dinagdagan ko ng explicit /dashboard path para hindi mag-404
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']); 

    // POS Route
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');

    // Inventory Resource
    Route::resource('inventory', InventoryController::class)->names([
        'index'   => 'inventory.index',
        'create'  => 'inventory.create',
        'store'   => 'inventory.store',
        'edit'    => 'inventory.edit',
        'update'  => 'inventory.update',
        'destroy' => 'inventory.destroy',
    ]);
});

/*
|--------------------------------------------------------------------------
| Admin-only routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    
    Route::get('/sales-report', [SalesReportController::class, 'index'])->name('sales.report');
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity.log');

    Route::prefix('maintenance')->group(function () {
        
        // User Maintenance
        Route::resource('users', UserController::class)->names([
            'index'   => 'maintenance.users.index',
            'create'  => 'maintenance.users.create',
            'store'   => 'maintenance.users.store',
            'edit'    => 'maintenance.users.edit',
            'update'  => 'maintenance.users.update',
            'destroy' => 'maintenance.users.destroy',
        ]);

        // Category Maintenance
        Route::resource('categories', CategoryController::class)->names([
            'index'   => 'maintenance.categories.index',
            'create'  => 'maintenance.categories.create',
            'store'   => 'maintenance.categories.store',
            'edit'    => 'maintenance.categories.edit',
            'update'  => 'maintenance.categories.update',
            'destroy' => 'maintenance.categories.destroy',
        ]);

        // Product Maintenance
        Route::resource('products', ProductController::class)->names([
            'index'   => 'maintenance.products.index',
            'create'  => 'maintenance.products.create',
            'store'   => 'maintenance.products.store',
            'edit'    => 'maintenance.products.edit',
            'update'  => 'maintenance.products.update',
            'destroy' => 'maintenance.products.destroy',
        ]);

        // Supplier Maintenance
        Route::resource('suppliers', SupplierController::class)->names([
            'index'   => 'maintenance.suppliers.index',
            'create'  => 'maintenance.suppliers.create',
            'store'   => 'maintenance.suppliers.store',
            'edit'    => 'maintenance.suppliers.edit',
            'update'  => 'maintenance.suppliers.update',
            'destroy' => 'maintenance.suppliers.destroy',
        ]);

        // Discount & VAT Maintenance
        Route::get('discount-vat', [DiscountVatController::class, 'index'])->name('maintenance.discount.vat.index');
        Route::put('discount-vat/vat', [DiscountVatController::class, 'updateVat'])->name('maintenance.discount.vat.updateVat');
        Route::post('discount-vat/discounts', [DiscountVatController::class, 'storeDiscount'])->name('maintenance.discount.vat.storeDiscount');
        Route::put('discount-vat/discounts/{discount}', [DiscountVatController::class, 'updateDiscount'])->name('maintenance.discount.vat.updateDiscount');
        Route::delete('discount-vat/discounts/{discount}', [DiscountVatController::class, 'destroyDiscount'])->name('maintenance.discount.vat.destroyDiscount');
    });
});