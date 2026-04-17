<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\Api\PenjualanApiController;
use App\Http\Controllers\Api\StatistikProdukController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Endpoint untuk list data lengkap: /api/penjualan
Route::get('/penjualan', [PenjualanApiController::class, 'index']);

// Endpoint khusus untuk Chart.js: /api/penjualan/chart
Route::get('/penjualan/chart', [PenjualanApiController::class, 'getChartData']);

// Endpoint data: http://localhost:8000/api/penjualan/chart
Route::get('/penjualan/chart', [PenjualanApiController::class, 'getChartData']);

// Versi API berbeda (v1)
Route::get('/v1/statistik', [StatistikProdukController::class, 'ambilData']);
Route::get('/produk-list', [StatistikProdukController::class, 'daftarBarang']);