<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PenjualanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'item_name' => $this->nama_barang,
            'month' => $this->bulan,
            'total_sold' => $this->penjualan,
            'formatted_date' => $this->created_at->format('d-m-Y'),
        ];
    }
}
