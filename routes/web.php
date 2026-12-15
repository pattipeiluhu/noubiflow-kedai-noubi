<?php

use App\Http\Controllers\ProcurementInventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('procurement.index');
});

Route::prefix('procurement-inventory')->name('procurement.')->group(function () {
    Route::get('/', [ProcurementInventoryController::class, 'index'])->name('index');
    Route::post('/suppliers', [ProcurementInventoryController::class, 'storeSupplier'])->name('suppliers.store');
    Route::post('/raw-materials', [ProcurementInventoryController::class, 'storeRawMaterial'])->name('raw-materials.store');
    Route::post('/purchases', [ProcurementInventoryController::class, 'storePurchase'])->name('purchases.store');
    Route::get('/purchases/{purchase}/receipt', [ProcurementInventoryController::class, 'downloadReceipt'])->name('purchases.receipt.download');
    Route::post('/stock/consume-fifo', [ProcurementInventoryController::class, 'consumeStockFifo'])->name('stock.consume-fifo');
});