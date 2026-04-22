<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FixedAssetController;
use App\Http\Controllers\JournalEntryController;
use App\Http\Controllers\PaymentVoucherController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesInvoiceController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard
Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ========== المحاسبة ==========
    Route::resource('accounts', AccountController::class);
    Route::resource('journal-entries', JournalEntryController::class);
    Route::post('journal-entries/{entry}/post', [JournalEntryController::class, 'post'])->name('journal-entries.post');

    // ========== جهات الاتصال ==========
    Route::resource('contacts', ContactController::class);
    Route::get('customers', [ContactController::class, 'customers'])->name('customers.index');
    Route::get('suppliers', [ContactController::class, 'suppliers'])->name('suppliers.index');

    // ========== المخازن والمنتجات ==========
    Route::resource('warehouses', WarehouseController::class);
    Route::resource('products', ProductController::class);

    // ========== المبيعات ==========
    Route::resource('sales-invoices', SalesInvoiceController::class);
    Route::post('sales-invoices/{invoice}/post', [SalesInvoiceController::class, 'post'])->name('sales-invoices.post');
    Route::post('sales-invoices/{invoice}/payment', [SalesInvoiceController::class, 'recordPayment'])->name('sales-invoices.payment');

    // ========== المشتريات ==========
    Route::resource('purchase-invoices', PurchaseInvoiceController::class);
    Route::post('purchase-invoices/{invoice}/post', [PurchaseInvoiceController::class, 'post'])->name('purchase-invoices.post');
    Route::post('purchase-invoices/{invoice}/payment', [PurchaseInvoiceController::class, 'recordPayment'])->name('purchase-invoices.payment');

    // ========== سندات القبض والصرف ==========
    Route::resource('payment-vouchers', PaymentVoucherController::class);

    // ========== الأصول الثابتة ==========
    Route::resource('fixed-assets', FixedAssetController::class);
    Route::post('fixed-assets/{asset}/depreciate', [FixedAssetController::class, 'calculateDepreciation'])->name('fixed-assets.depreciate');

    // ========== المصروفات ==========
    Route::resource('expenses', ExpenseController::class);

    // ========== التقارير ==========
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/trial-balance', [ReportController::class, 'trialBalance'])->name('trial-balance');
        Route::get('/income-statement', [ReportController::class, 'incomeStatement'])->name('income-statement');
        Route::get('/balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance-sheet');
        Route::get('/general-ledger', [ReportController::class, 'generalLedger'])->name('general-ledger');
        Route::get('/account-statement', [ReportController::class, 'accountStatement'])->name('account-statement');
        Route::get('/contact-statement', [ReportController::class, 'contactStatement'])->name('contact-statement');
        Route::get('/sales-report', [ReportController::class, 'salesReport'])->name('sales-report');
        Route::get('/purchase-report', [ReportController::class, 'purchaseReport'])->name('purchase-report');
        Route::get('/inventory-report', [ReportController::class, 'inventoryReport'])->name('inventory-report');
        Route::get('/aging-report', [ReportController::class, 'agingReport'])->name('aging-report');
    });
});

require __DIR__.'/auth.php';
