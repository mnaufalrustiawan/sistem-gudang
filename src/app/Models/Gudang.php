<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $table = 'gudang';
    protected $primaryKey = 'id_gudang';
    protected $fillable = ['nama_gudang', 'lokasi'];

    public function stokgudang()
    {
        return $this->hasMany(StockGudang::class, 'id_gudang', 'id_gudang');
    }

    public function transaksiMasuk()
    {
        return $this->hasMany(TransaksiMasuk::class, 'id_gudang', 'id_gudang');
    }

    public function transaksiKeluar()
    {
        return $this->hasMany(TransaksiKeluar::class, 'id_gudang', 'id_gudang');
    }

    public function muutasiKeluar()
    {
        return $this->hasMany(TransaksiMutasi::class, 'id_gudang_asal', 'id_gudang');

    }

    public function mutasiMasuk()
    {
        return $this->hasMany(TransaksiMutasi::class, 'id_gudang_tujuan', 'id_gudang');
    }

    public function stockOpname()
    {
        return $this->hasMany(StockOpname::class, 'id_gudang', 'id_gudang');
    }
}
