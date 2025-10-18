<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Auth routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
    });
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Products routes
    Route::apiResource('products', \App\Http\Controllers\Api\ProductController::class);

    // Orders routes
    Route::apiResource('orders', \App\Http\Controllers\Api\OrderController::class);

    // Shop routes
    Route::apiResource('shops', \App\Http\Controllers\Api\ShopController::class);

    // Messages routes
    Route::apiResource('messages', \App\Http\Controllers\Api\MessageController::class);
});
