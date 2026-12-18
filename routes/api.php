<?php

use App\Http\Controllers\Api\KendaraanApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/kendaraan', [KendaraanApiController::class, 'index']);
Route::post('/kendaraan', [KendaraanApiController::class, 'store']);
Route::delete('/kendaraan/{id}', [KendaraanApiController::class, 'destroy']);