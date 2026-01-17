<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('kasirs', App\Http\Controllers\Api\KasirController::class);
Route::apiResource('barangs', App\Http\Controllers\Api\BarangController::class);
Route::apiResource('juals', App\Http\Controllers\Api\JualController::class);
Route::apiResource('detail_juals', App\Http\Controllers\Api\DetailJualController::class);
