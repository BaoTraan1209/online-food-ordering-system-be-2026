<?php

use App\Http\Controllers\InternalController;
use Illuminate\Support\Facades\Route;

// Tiền tố /internal – chỉ gọi trong mạng Docker, gateway không mở ra ngoài

Route::get('verify', [InternalController::class, 'verify'])->middleware(['auth:api', 'active']);
Route::get('users', [InternalController::class, 'users']);
Route::get('users/{user}', [InternalController::class, 'showUser'])->whereUuid('user');
