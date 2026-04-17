<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiPenjualanController;
use App\Http\Controllers\PenjualanController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/penjualan', [ApiPenjualanController::class, 'index']);
Route::get('/penjualan/chart', [PenjualanController::class, 'getChartData']);