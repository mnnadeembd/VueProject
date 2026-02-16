<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\DivisionController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VendorController;
use Laravel\Sanctum\Sanctum;

Route::apiResource('vendors', VendorController::class);

Route::apiResource('users', UserController::class);


Route::controller(AuthController::class)->group(function(){
    Route::post('register', 'register');
    Route::post('login', 'login');
    // Route::post('logout', 'logout');
});
Route::middleware('auth:sanctum')->group(function(){
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::apiResource('/customers', CustomerController::class);

Route::apiResource('/districts', DistrictController::class);
Route::apiResource('/divisions', DivisionController::class);
