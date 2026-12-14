<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $daftarBarang = Barang::with('kategori')
            ->withSum('stokGudang as total_stok', 'stok')
            ->when($request->q, fn ($query, $q) => $query->where('nama', 'like', "%{$q}%"))
            ->when($request->kategori, fn ($query, $id) => $query->where('id_kategori', $id))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $daftarKategori = Kategori::orderBy('nama_kategori')->get();

        return view('barang.index', compact('daftarBarang', 'daftarKategori'));
    }

    public function create()
    {
        return view('barang.form', [
            'barang'         => new Barang(),
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Barang::create($this->validasi($request));

        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.form', [
            'barang'         => $barang,
            'daftarKategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $barang->update($this->validasi($request, $barang));

        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil diubah.');
    }

    public function destroy(Barang $barang)
    {
        $sudahDipakai = $barang->detailMasuk()->exists()
            || $barang->detailKeluar()->exists()
            || $barang->detailMutasi()->exists()
            || $barang->detailOpname()->exists();

        if ($sudahDipakai) {
            return back()->with('gagal', 'Barang tidak bisa dihapus karena sudah punya riwayat transaksi.');
        }

        DB::transaction(function () use ($barang) {
            $barang->stokGudang()->delete();
            $barang->delete();
        });

        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil dihapus.');
    }

    private function validasi(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama'        => [
                'required', 'string', 'max:150',
                Rule::unique('barang', 'nama')->ignore($barang?->id_barang, 'id_barang'),
            ],
            'ket'         => ['nullable', 'string', 'max:255'],
        ]);
    }
}