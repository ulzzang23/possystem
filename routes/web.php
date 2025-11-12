<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\Admin\SaleController as AdminSaleController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\CashController as AdminCashController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\StockAdjustmentController as AdminStockAdjustmentController;
use App\Http\Controllers\Admin\StockOpnameController as AdminStockOpnameController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ProfileSettingsController as AdminProfileSettingsController;
use App\Http\Controllers\Admin\SocialMediaController as AdminSocialMediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');  
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', AdminUserController::class);
        Route::resource('roles', AdminRoleController::class);
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('products', AdminProductController::class);
        Route::resource('customers', AdminCustomerController::class);
        Route::resource('suppliers', AdminSupplierController::class);
        Route::resource('sales', AdminSaleController::class);
        Route::get('sales/{sale}/receipt', [AdminSaleController::class, 'receipt'])->name('sales.receipt');
        Route::resource('purchases', AdminPurchaseController::class);
        Route::resource('cash', AdminCashController::class);
        Route::resource('transactions', AdminTransactionController::class);

        Route::resource('stock-adjustments', AdminStockAdjustmentController::class);
        Route::resource('stock-opname', AdminStockOpnameController::class);
        Route::get('stock-activities', [AdminStockOpnameController::class, 'activities'])
            ->name('stock.activities');

        // Reports
        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
        Route::get('reports/purchases', [AdminReportController::class, 'purchases'])->name('reports.purchases');
        Route::get('reports/profit-loss', [AdminReportController::class, 'profitLoss'])->name('reports.profit_loss');
        Route::get('reports/logs', [AdminReportController::class, 'logs'])->name('reports.logs');
        Route::get('reports/export/{type}', [AdminReportController::class, 'export'])->name('reports.export');

        // Profile & Social Media Management
        Route::get('profile', [AdminProfileSettingsController::class, 'index'])->name('profile.index');
        Route::post('profile', [AdminProfileSettingsController::class, 'update'])->name('profile.update');
        Route::resource('social-media', AdminSocialMediaController::class)->parameters([
            'social-media' => 'social_medium'
        ]);
    });
});

require __DIR__.'/auth.php';
