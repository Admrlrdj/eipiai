<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenjualanViewController extends Controller
{
    /**
     * Menampilkan halaman grafik utama.
     */
    public function index()
    {
        return view('grafik_penjualan');
    }
}
