<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\WarehouseController;

Route::post('/login', [AuthController::class, 'login']);

// Route::middleware(['auth:sanctum','request.logger'])->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/stock', [StockController::class, 'store']);
    Route::get('/warehouses/{id}/report', [WarehouseController::class, 'report']);
// });
