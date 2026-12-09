<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PlayStationController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\RentalController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ReturnController;
use App\Http\Controllers\Api\ReportController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/playstations', [PlayStationController::class, 'index']);
Route::get('/playstations/{playstation}', [PlayStationController::class, 'show']);
Route::get('/games', [GameController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    Route::post('/rentals', [RentalController::class, 'store']);
    Route::get('/rentals', [RentalController::class, 'index']);
    Route::get('/rentals/{rental}', [RentalController::class, 'show']);
    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel']);

    Route::post('/payments', [PaymentController::class, 'store']);

    Route::middleware('role:admin')->group(function () {
        Route::post('/playstations', [PlayStationController::class, 'store']);
        Route::put('/playstations/{playstation}', [PlayStationController::class, 'update']);
        Route::delete('/playstations/{playstation}', [PlayStationController::class, 'destroy']);
        Route::post('/games', [GameController::class, 'store']);
        Route::post('/payments/{payment}/verify', [PaymentController::class, 'verify']);
        Route::post('/returns', [ReturnController::class, 'store']);
        Route::get('/reports', [ReportController::class, 'index']);
    });
});
