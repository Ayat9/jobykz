<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CatalogApiController;
use App\Http\Controllers\Api\CheckoutApiController;
use App\Http\Controllers\Api\HomeApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/settings', [HomeApiController::class, 'settings']);
    Route::get('/home', [HomeApiController::class, 'index']);

    Route::get('/catalog', [CatalogApiController::class, 'index']);
    Route::get('/products/{slug}', [ProductApiController::class, 'show']);

    Route::get('/cart', [CartApiController::class, 'index']);
    Route::post('/cart/add', [CartApiController::class, 'add']);
    Route::post('/cart/update', [CartApiController::class, 'update']);
    Route::post('/cart/remove', [CartApiController::class, 'remove']);

    Route::post('/checkout', [CheckoutApiController::class, 'store']);
});
