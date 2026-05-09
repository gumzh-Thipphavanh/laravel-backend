<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// API Routes (prefix: api)
// Route::apiResource('employees', EmployeeController::class);
// Route::get('employees-report', [EmployeeController::class, 'customQuery'])->name('employees.report');

// Public routes (no authentication needed)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Employee CRUD Operations
    Route::apiResource('employees', EmployeeController::class);
    Route::get('employees-report', [EmployeeController::class, 'customQuery']);
});
