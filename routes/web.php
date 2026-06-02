<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::resource('/dashboard', DashboardController::class);

    Route::delete('/user/bulkDelete', [UserController::class, 'bulkDelete'])->name('user.bulkDelete');
    Route::resource('/user', UserController::class);

    Route::delete('/service/bulkDelete', [ServiceController::class, 'bulkDelete'])->name('service.bulkDelete');
    
    Route::get('/transaction/{id}/receipt', [TransactionController::class, 'receipt'])->name('transaction.receipt');
    Route::delete('/transaction/bulkDelete', [TransactionController::class, 'bulkDelete'])->name('transaction.bulkDelete');
    Route::resource('/transaction', TransactionController::class);
});
Route::resource('/service', ServiceController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
