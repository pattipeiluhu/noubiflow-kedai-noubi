<?php

use App\Http\Controllers\KatalogAdminController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanDashboardController;
use App\Http\Controllers\ProcurementInventoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Katalog & Pre-Order (publik, tanpa login)
Route::name('katalog.')->controller(KatalogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/checkout', 'checkout')->middleware('throttle:10,1')->name('checkout');
    Route::get('/cek-pesanan', 'track')->middleware('throttle:20,1')->name('track');
    Route::get('/pesanan/{order}', 'status')->name('status');
    Route::post('/pesanan/{order}/bukti', 'uploadProof')->name('proof');
    Route::get('/pesanan/{order}/invoice', 'invoice')->name('invoice');
});

// TODO: tambahkan ->middleware('auth') setelah auth dari Noufal di-merge
Route::middleware('auth')->prefix('kelola')->name('kelola.')->controller(KatalogAdminController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/products', 'saveProduct')->name('products.store');
    Route::put('/products/{product}', 'saveProduct')->name('products.update');
    Route::delete('/products/{product}', 'deleteProduct')->name('products.destroy');
    Route::post('/batches', 'storeBatch')->name('batches.store');
    Route::patch('/batches/{batch}', 'toggleBatch')->name('batches.toggle');
    Route::post('/zones', 'storeZone')->name('zones.store');
    Route::patch('/orders/{order}/status', 'updateStatus')->name('orders.status');
    Route::get('/orders/{order}/proof', 'proof')->name('orders.proof');
});

Route::middleware('auth')->prefix('procurement-inventory')->name('procurement.')->group(function () {
    Route::get('/', [ProcurementInventoryController::class, 'index'])->name('index');
    Route::post('/suppliers', [ProcurementInventoryController::class, 'storeSupplier'])->name('suppliers.store');
    Route::post('/raw-materials', [ProcurementInventoryController::class, 'storeRawMaterial'])->name('raw-materials.store');
    Route::post('/purchases', [ProcurementInventoryController::class, 'storePurchase'])->name('purchases.store');
    Route::get('/purchases/{purchase}/receipt', [ProcurementInventoryController::class, 'downloadReceipt'])->name('purchases.receipt.download');
    Route::post('/stock/consume-fifo', [ProcurementInventoryController::class, 'consumeStockFifo'])->name('stock.consume-fifo');
});

Route::middleware(['auth', 'role:admin'])->prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/dashboard', [LaporanDashboardController::class, 'index'])->name('dashboard');
    Route::post('/cash-flows', [LaporanDashboardController::class, 'store'])->name('cash-flows.store');
    Route::get('/export/excel', [LaporanDashboardController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/pdf', [LaporanDashboardController::class, 'exportPdf'])->name('export.pdf');
});

// Autentikasi internal kedai
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


