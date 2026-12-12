<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKeluar extends Model
{
    protected $table = 'detail_keluar';
    protected $fillable = ['id_transaksi_keluar', 'id_barang', 'jumlah'];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiKeluar::class, 'id_transaksi_keluar', 'id_transaksi_keluar');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
