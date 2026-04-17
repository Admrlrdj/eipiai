<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistikProdukController extends Controller
{
    public function ambilData(Request $request)
    {
        $namaBarang = $request->query('barang');

        $query = DB::table('tabel_penjualan')
            ->select('bulan', DB::raw('SUM(penjualan) as total'))
            ->groupBy('bulan')
            ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')");

        // Filter berdasarkan nama barang jika parameter dikirim
        if ($namaBarang && $namaBarang !== 'Semua') {
            $query->where('nama_barang', $namaBarang);
        }

        $hasil = $query->get();

        return response()->json([
            'labels' => $hasil->pluck('bulan'),
            'datasets' => [
                [
                    'label' => 'Jumlah Penjualan ' . ($namaBarang ?? 'Semua Barang'),
                    'data' => $hasil->pluck('total'),
                    'backgroundColor' => 'rgba(255, 99, 132, 0.5)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 2,
                    'fill' => true,
                ]
            ]
        ]);
    }

    // Mendapatkan daftar barang unik untuk dropdown filter
    public function daftarBarang()
    {
        $barang = DB::table('tabel_penjualan')
            ->distinct()
            ->pluck('nama_barang');

        return response()->json($barang);
    }
}
