<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use RuntimeException;        

class StokGudang extends Model
{
    protected $table = 'stok_gudang';
    protected $fillable = ['id_barang', 'id_gudang', 'stok'];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'id_gudang', 'id_gudang');
    }

    protected static function ambilBaris(int $idBarang, int $idGudang):self
    {
        $baris = static::where('id_barang', $idBarang)
            ->where('id_gudang', $idGudang)
            ->lockForUpdate()
            ->first();

        return $baris ?? static::create([
            'id_barang' => $idBarang,
            'id_gudang' => $idGudang,
            'stok' => 0,
        ]);
    }

    public static function cekStok(int $idBarang, int $idGudang): int
    {
        return (int) static::where('id_barang', $idBarang)
            ->where('id_gudang', $idGudang)
            ->value('stok');
    }

    public static function tambahStok(int $idBarang, int $idGudang, int $jumlah): void
    {
        static::ambilBaris($idBarang, $idGudang)->increment('stok', $jumlah);
    }

    public static function kurangiStok(int $idBarang, int $idGudang, int $jumlah): void 
    {
        $baris = static::ambilBaris($idBarang, $idGudang);

        if ($baris->stok < $jumlah) {
            throw new RuntimeException("stok tidak cukup (tersedia {$baris->stok}, diminta {$jumlah}).");
        }

        $baris->decrement('stok', $jumlah);
    }

    public static function sesuaikanStok (int $idBarang, int $idGudang, int $stokBaru): void 
    {
        $baris = static::ambilBaris($idBarang, $idGudang);
        $baris->update(['stok' => $stokBaru]);
    }
}
