<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffAuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/get', [BarangController::class, 'getAll']);
Route::get('/in', [BarangController::class, 'getAllIn']);
Route::get('/out', [BarangController::class, 'getAllOut']);
Route::get('/get/{id}', [BarangController::class, 'getItem']);
Route::post('/create', [BarangController::class, 'create']);
Route::post('/update/{id}', [BarangController::class, 'update']);
Route::delete('/delete/{filename}', [BarangController::class, 'delete']);
Route::post('/out', [BarangController::class, 'out']);

// Routing staff
// Public: login
Route::post('/staff/login', [StaffAuthController::class, 'login']);
Route::post('/staff', [StaffController::class, 'store']);
// Protected: CRUD and logout
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/staff', [StaffController::class, 'index']);
    Route::get('/staff/{id}', [StaffController::class, 'show']);
    Route::post('/staff/{id}', [StaffController::class, 'update']);
    Route::delete('/staff/{id}', [StaffController::class, 'destroy']);

    // Logout (requires authentication)
    Route::post('/staff/logout', [StaffAuthController::class, 'logout']);
});