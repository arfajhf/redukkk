<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('api.auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/admin/profile', fn () => response()->json([
        'message' => 'Halo admin, endpoint ini hanya untuk admin.',
    ]))->middleware('role:admin');

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
    });

    Route::get('/pengguna/profile', fn () => response()->json([
        'message' => 'Halo pengguna, endpoint ini hanya untuk pengguna.',
    ]))->middleware('role:pengguna');
});
