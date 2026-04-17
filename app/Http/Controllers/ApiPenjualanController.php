<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class ApiPenjualanController extends Controller
{
    public function index()
    {
        $data = Penjualan::orderBy('id', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'pesan' => 'Data penjualan berhasil diambil',
            'data' => $data
        ]);
    }
}