<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::delete('logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
        Route::get('me', [\App\Http\Controllers\Api\AuthController::class, 'me']);
        Route::post('me', [\App\Http\Controllers\Api\AuthController::class, 'updateProfile']);
        Route::put('password', [\App\Http\Controllers\Api\AuthController::class, 'updatePassword']);
        Route::get('refresh', [\App\Http\Controllers\Api\AuthController::class, 'refresh']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::apiResource('modalities', \App\Http\Controllers\ModalityController::class);
    Route::apiResource('locations', \App\Http\Controllers\LocationController::class)->except(['show', 'update']);
    Route::apiResource('qa-logs', \App\Http\Controllers\QaLogController::class)->only(['index', 'store']);
});
