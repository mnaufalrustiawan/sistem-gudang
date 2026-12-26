<?php

namespace App\Services;

use App\Exceptions\StokTidakCukupException;
use App\Models\StokGudang;

/**
 * Satu-satunya tempat yang boleh mengubah tabel stok_gudang.
 * Method tambah/kurangi/sesuaikan WAJIB dipanggil di dalam DB::transaction().
 */
class StokService
{
    public function cekStok(int $idBarang, int $idGudang): int
    {
        return (int) StokGudang::where('id_barang', $idBarang)
            ->where('id_gudang', $idGudang)
            ->value('stok');
    }

    public function tambahStok(int $idBarang, int $idGudang, int $jumlah): void
    {
        $this->ambilBaris($idBarang, $idGudang)->increment('stok', $jumlah);
    }

    public function kurangiStok(int $idBarang, int $idGudang, int $jumlah): void
    {
        $baris = $this->ambilBaris($idBarang, $idGudang);

        if ($baris->stok < $jumlah) {
            throw new StokTidakCukupException($idBarang, $idGudang, $baris->stok, $jumlah);
        }

        $baris->decrement('stok', $jumlah);
    }

    // dipakai saat opname disetujui (Tahap 7)
    public function sesuaikanStok(int $idBarang, int $idGudang, int $stokBaru): void
    {
        $this->ambilBaris($idBarang, $idGudang)->update(['stok' => $stokBaru]);
    }

    // pastikan baris stok ada (firstOrCreate), lalu kunci baris itu (lockForUpdate)
    private function ambilBaris(int $idBarang, int $idGudang): StokGudang
    {
        $kunci = ['id_barang' => $idBarang, 'id_gudang' => $idGudang];

        StokGudang::firstOrCreate($kunci, ['stok' => 0]);

        return StokGudang::where($kunci)->lockForUpdate()->firstOrFail();
    }
}