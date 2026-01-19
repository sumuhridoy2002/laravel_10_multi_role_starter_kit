<?php

use App\Http\Controllers\Api\Customer\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

# Customer Auth API
Route::controller(LoginController::class)->group(function () {
    Route::post('/v1/customer/login', 'login');
});

# Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/customer/profile', function (Request $request) {
        return $request->user();
    });
});