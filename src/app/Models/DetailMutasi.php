<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailMutasi extends Model
{
    protected $table = 'detail_mutasi';
    protected $fillable = 
    [
        'id_transaksi_mutasi',
        'id_barang',
        'jumlah',
    ];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiMutasi::class, 'id_transaksi_mutasi', 'id_transaksi_mutasi');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
