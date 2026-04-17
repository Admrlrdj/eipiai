<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'tabel_penjualan';
    protected $fillable = ['nama_barang', 'bulan', 'penjualan'];
}