<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Tất cả route trong file này tự có tiền tố /api

// ===== Không cần đăng nhập =====
Route::post('auth/register', [AuthController::class, 'register'])->middleware('throttle:10,1'); // tối đa 10 lần/phút
Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// ===== Cần đăng nhập (cả 6 role) =====
// auth:api  → kiểm tra JWT hợp lệ
// active    → tài khoản chưa bị khóa
Route::middleware(['auth:api', 'active'])->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::put('auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('auth/password', [AuthController::class, 'changePassword']);

    // ===== Chỉ admin =====
    Route::middleware('role:admin')->group(function () {
        Route::get('users', [UserController::class, 'index']);
        Route::post('users', [UserController::class, 'store']);
        Route::get('users/{user}', [UserController::class, 'show'])->whereUuid('user');
        Route::put('users/{user}/role', [UserController::class, 'updateRole'])->whereUuid('user');
        Route::patch('users/{user}/status', [UserController::class, 'updateStatus'])->whereUuid('user');
        Route::get('roles', [RoleController::class, 'index']);
    });
});
