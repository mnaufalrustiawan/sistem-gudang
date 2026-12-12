<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailMasuk extends Model
{
    protected $table = 'detail_masuk';
    protected $fillable = ['id_transaksi_masuk', 'id_barang', 'jumlah'];

    public function transaksi()
    {
        return $this->belongsTo(TransaksiMasuk::class, 'id_transaksi_masuk', 'id_transaksi_masuk');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
