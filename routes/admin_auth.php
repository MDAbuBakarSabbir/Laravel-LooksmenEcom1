<?php

// use App\Http\Controllers\Admin\Auth\AdminLoginController;

use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\Auth\RegisteredAdminController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware('guest:admin')->group(function () {
    Route::get('register', [RegisteredAdminController::class, 'create'])->name('admin.register');
    Route::post('register', [RegisteredAdminController::class, 'store']);

    Route::post('login', [AdminLoginController::class, 'store']);

    Route::get('login', [AdminLoginController::class, 'index'])->name('admin.login');
});

Route::prefix('admin')->middleware(['auth:admin'])->group(function () {

    Route::post('logout', [AdminLoginController::class, 'destroy'])
    ->name('admin.logout');
});


