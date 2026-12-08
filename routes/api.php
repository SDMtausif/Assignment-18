<?php

use App\Http\Controllers\Api\User\Auth\LoginController;
use App\Http\Controllers\Api\User\Auth\RegisterController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('register', [RegisterController::class, 'register']);
    Route::post('login', [LoginController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [LoginController::class, 'logout']);

        Route::prefix('user')->controller(UserController::class)->group(function () {
            Route::get('/', 'user');
            Route::put('/update', 'update');
            Route::patch('/update', 'update');
            Route::put('/change-password', 'changePassword');
            Route::post('/change-password', 'changePassword');
        });
    });
});
