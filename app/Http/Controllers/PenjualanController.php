<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function getChartData()
    {
        // Mengelompokkan data berdasarkan bulan dan menjumlahkan total penjualannya
        $data = DB::table('tabel_penjualan')
            ->select('bulan', DB::raw('SUM(penjualan) as total'))
            ->groupBy('bulan')
            ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
            ->get();

        return response()->json([
            'labels' => $data->pluck('bulan'),
            'datasets' => [
                [
                    'label' => 'Total Penjualan Gabungan',
                    'data' => $data->pluck('total'),
                    'backgroundColor' => 'rgba(75, 192, 192, 0.5)',
                    'borderColor' => 'rgba(75, 192, 192, 1)',
                    'borderWidth' => 1
                ]
            ]
        ]);
    }

    public function index()
    {
        return view('grafik_penjualan');
    }
}