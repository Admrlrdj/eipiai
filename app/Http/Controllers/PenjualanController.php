<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    public function index()
    {
        return view('chart');
    }

    public function getChartData()
    {
        $data = Penjualan::orderBy('id', 'asc')->get();
        return response()->json($data);
    }
}