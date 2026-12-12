<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOpname extends Model
{
    protected $table = 'detail_opname';
    protected $fillable = 
    [
        'id_opname',
        'id_barang',
        'waktu_hitung',
        'stok_sistem',
        'stok_fisik',
        'alasan',

    ];

    protected function casts(): array 
    {
        return ['wahtu_hitung' => 'datetime'];
    }
    public function getSelisihAttribute(): ?int
    {
        if ($this->stok_fisik === null) {
            return null;
        }

        return $this->stok_fisik - $this->stok_sistem;
    }

    public function opname()
    {
        return $this->belongsTo(StokOpname::class, 'id_opname', 'id_stok_opname');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
