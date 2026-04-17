<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PenjualanViewController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/grafik', [PenjualanController::class, 'index']);
Route::get('/laporan-penjualan', [PenjualanViewController::class, 'index']);

Route::get('/monitoring', function () {
    return view('monitor_penjualan');
})->name('dashboard.monitor');