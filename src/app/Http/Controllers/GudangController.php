<?php

namespace App\Http\Controllers;

use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


class GudangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $daftarGudang = Gudang::withSum('stokGudang as total_stok', 'stok')
            ->when($request->q, function ($query, $q) {
                $query->where(fn ($w) => $w->where('nama_gudang', 'like', "%{$q}%")
                                            ->orWhere('lokasi', 'like', "%{$q}%"));
            })
            ->orderBy('nama_gudang')
            ->paginate(10)
            ->withQueryString();
        return view('gudang.index', compact('daftarGudang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('gudang.form', ['gudang' => new Gudang()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gudang::create($this->validasi($request));

        return redirect()->route('gudang.index')->with('sukses', 'Gudang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gudang $gudang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gudang $gudang)
    {
        return view('gudang.form', compact('gudang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gudang $gudang)
    {
        $gudang->update($this->validasi($request, $gudang));

        return redirect()->route('gudang.index')->with('sukses', 'gudang berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gudang $gudang)
    {
        $sudahDipakai = $gudang->transaksiMasuk()->exists()
            ||$gudang->transaksiKeluar()->exists()
            ||$gudang->mutasikeluar()->exists()
            ||$gudang->mutasiMasuk()->exists()
            ||$gudang->stokOpname()->exists();
        
        if ($sudahDipakai) {
            return back()->with('gagal', 'Gudang tidak bisa dihapus karena sudah punya riwayat transaksi.');
        }
        DB::transaction(function () use ($gudang) {
            $gudang->stokGudang()->delete();
            $gudang->delete();
        });
        return redirect()->route('gudang.index')->with('sukses', 'Gudang berhasil dihapus.');
    }
    
    private function validasi(Request $request, ?Gudang $gudang = null): array
    {
        return $request->validate([
            'nama_gudang' => [
                'required', 'string', 'max:100',
                Rule::unique('gudang', 'nama_gudang')->ignore($gudang?->id_gudang, 'id_gudang'),
            ],
            'lokasi' => ['nullable', 'string', 'max:225'],
        ]);
    }
}
