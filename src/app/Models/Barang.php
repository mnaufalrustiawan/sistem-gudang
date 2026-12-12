<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    protected $fillable = ['id_kategori', 'nama', 'ket'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function stockGudang()
    {
        return $this->hasMany(StokGudang::class, 'id_barang', 'id_barang');
    }

    public function detailKeluar()
    {
        return $this->hasMany(DetailKeluar::class, 'id_barang', 'id_barang');
    }

    public function detailMasuk()
    {
        return $this->hasMany(DetailMasuk::class, 'id_barang', 'id_barang');
    }
    
    public function detailMutasi()
    {
        return $this->hasMany(DetailMutasi::class, 'id_barang', 'id_barang');
    }
    
    public function detailOpname()
    {
        return $this->hasMany(DetailOpname::class, 'id_barang', 'id_barang');
    }

}
