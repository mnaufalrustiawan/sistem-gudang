<?php

namespace App\Exceptions;

use App\Models\Barang;
use App\Models\Gudang;
use RuntimeException;

class StokTidakCukupException extends RuntimeException
{
    public function __construct(int $idBarang, int $idGudang, int $tersedia, int $diminta)
    {
        $namaBarang = Barang::find($idBarang)?->nama ?? "ID {$idBarang}";
        $namaGudang = Gudang::find($idGudang)?->nama_gudang ?? "ID {$idGudang}";

        parent::__construct(
            "Stok {$namaBarang} di {$namaGudang} tidak cukup (tersedia {$tersedia}, diminta {$diminta})."
        );
    }
}