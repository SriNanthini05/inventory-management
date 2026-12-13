<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockHistoryController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductController::class);

Route::resource('purchases', PurchaseController::class);

Route::resource('sales', SaleController::class);

Route::get('/stock', [StockController::class, 'index'])->name('stock.index');

Route::get('/stock-history', [StockHistoryController::class, 'index'])
    ->name('stock.history');
