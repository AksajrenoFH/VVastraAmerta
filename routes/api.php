<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\DashboardController;
use App\Http\Controllers\api\ProfileController;
use App\Http\Controllers\api\TransactionController;
use App\Http\Controllers\api\NotificationController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // user
    Route::get('/dashboard', [DashboardController::class, 'index']);
    /**
     * transaction
     */
    Route::get('/history', [TransactionController::class, 'history']);
    Route::get('/detail/{id}', [TransactionController::class, 'show']);

    // notification
    Route::get('/notification', [NotificationController::class, 'index']);
    Route::post('/notification/{id}/read', [NotificationController::class, 'markAsRead']);

    // profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
});
