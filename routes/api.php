<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/get', [BarangController::class, 'getAll']);
Route::get('/getIn', [BarangController::class, 'getAllIn']);
Route::get('/getOut', [BarangController::class, 'getAllOut']);
Route::get('/get/{id}', [BarangController::class, 'getItem']);
Route::post('/create', [BarangController::class, 'create']);
Route::post('/update/{id}', [BarangController::class, 'update']);
Route::delete('/delete/{filename}', [BarangController::class, 'delete']);
Route::post('/out', [BarangController::class, 'out']);