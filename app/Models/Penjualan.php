<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     * Secara default Laravel mencari jamak dari nama model, 
     * jadi kita perlu override ke 'tabel_penjualan'.
     *
     * @var string
     */
    protected $table = 'tabel_penjualan';

    /**
     * Atribut yang dapat diisi melalui mass assignment (fillable).
     * Ini penting agar Anda bisa menggunakan Penjualan::create([...]).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_barang',
        'bulan',
        'penjualan',
    ];

    /**
     * Jika Anda ingin memastikan tipe data 'penjualan' selalu integer
     * saat diambil dari database.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'penjualan' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeBulan($query, $bulan)
    {
        return $query->where('bulan', $bulan);
    }
}
