<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DevOrderController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\RestaurantController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/restaurants', [RestaurantController::class, 'index']);
    Route::get('/restaurants/{restaurant}/menus', [RestaurantController::class, 'menus']);
    Route::get('/restaurants/{restaurant}/reviews', [RestaurantController::class, 'reviews']);

    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::get('/orders/{order}/tracking', [OrderController::class, 'tracking']);

    Route::post('/reviews', [ReviewController::class, 'store']);

    Route::post('/dev/orders/{order}/advance', [DevOrderController::class, 'advance']);
});
