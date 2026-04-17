<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Http\Resources\PenjualanResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanApiController extends Controller
{
    /**
     * Mengambil semua data penjualan (Versi Standard)
     */
    public function index()
    {
        $penjualan = Penjualan::all();
        return PenjualanResource::collection($penjualan);
    }

    /**
     * Mengambil data khusus untuk Chart.js (Agregasi)
     */
    public function getChartData()
    {
        $data = DB::table('tabel_penjualan')
            ->select('bulan', DB::raw('SUM(penjualan) as total'))
            ->groupBy('bulan')
            ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni')")
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data untuk grafik berhasil diambil',
            'data' => [
                'labels' => $data->pluck('bulan'),
                'values' => $data->pluck('total'),
            ]
        ], 200);
    }
}