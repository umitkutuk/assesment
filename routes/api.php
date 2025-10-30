<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;


Route::prefix('orders')
    ->group(function () {
        Route::post('/', [OrderController::class, 'store']);
    });

Route::prefix('customers')
    ->group(function () {
        Route::get('/', [CustomerController::class, 'index']);
    });
