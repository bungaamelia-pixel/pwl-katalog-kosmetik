<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CosmeticController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/cosmetics', [CosmeticController::class, 'index']);
Route::get('/cosmetics/{cosmetic}', [CosmeticController::class, 'show']);

// Protected (auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/cosmetics', [CosmeticController::class, 'store']);
    Route::match(['put', 'patch'], '/cosmetics/{cosmetic}', [CosmeticController::class, 'update']);
    Route::delete('/cosmetics/{cosmetic}', [CosmeticController::class, 'destroy']);
});