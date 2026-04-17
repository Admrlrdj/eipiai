<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ApiPenjualanController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/chart', [PenjualanController::class, 'index']);