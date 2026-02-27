<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/order/{order}/invoice.pdf', [OrderController::class, 'invoice'])->name('order.invoice');

Route::prefix('api')->middleware('web')->group(base_path('routes/api.php'));

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*')->name('spa');
