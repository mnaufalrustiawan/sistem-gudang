<?php

namespace App\Http\Controllers;

use App\Exceptions\StokTidakCukupException;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\TransaksiMutasi;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiMutasiController extends Controller
{
    public function __construct(private StokService $stok)
    {
    }

    public function index(Request $request)
    {
        $daftarTransaksi = TransaksiMutasi::with(['gudangAsal', 'gudangTujuan', 'user'])
            ->withSum('detail as total_barang', 'jumlah')
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->gudang, function ($q, $v) {
                $q->where(fn ($w) => $w->where('id_gudang_asal', $v)->orWhere('id_gudang_tujuan', $v));
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id_transaksi_mutasi')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi-mutasi.index', [
            'daftarTransaksi' => $daftarTransaksi,
            'daftarGudang'    => Gudang::orderBy('nama_gudang')->get(),
        ]);
    }

    public function create()
    {
        return view('transaksi-mutasi.form', $this->dataForm(new TransaksiMutasi(['tanggal' => now()]), [[]]));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        try {
            DB::transaction(function () use ($data, $request) {
                $transaksi = TransaksiMutasi::create($this->header($data) + [
                    'id_user' => $request->user()->id_user,
                ]);

                $this->simpanDetail($transaksi, $data['items']);
            });
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->with('gagal', $e->getMessage());
        }

        return redirect()->route('transaksi-mutasi.index')->with('sukses', 'Mutasi berhasil disimpan.');
    }

    public function show(TransaksiMutasi $transaksi)
    {
        $transaksi->load(['gudangAsal', 'gudangTujuan', 'user', 'detail.barang.kategori']);

        return view('transaksi-mutasi.show', compact('transaksi'));
    }

    public function edit(TransaksiMutasi $transaksi)
    {
        $items = $transaksi->detail
            ->map(fn ($d) => ['id_barang' => $d->id_barang, 'jumlah' => $d->jumlah])
            ->all();

        return view('transaksi-mutasi.form', $this->dataForm($transaksi, $items));
    }

    public function update(Request $request, TransaksiMutasi $transaksi)
    {
        $data = $this->validasi($request);

        try {
            DB::transaction(function () use ($transaksi, $data) {
                $this->batalkanStok($transaksi);
                $transaksi->detail()->delete();

                $transaksi->update($this->header($data));
                $this->simpanDetail($transaksi, $data['items']);
            });
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->with('gagal', 'Mutasi tidak bisa diubah. ' . $e->getMessage());
        }

        return redirect()->route('transaksi-mutasi.index')->with('sukses', 'Mutasi berhasil diubah.');
    }

    public function destroy(TransaksiMutasi $transaksi)
    {
        try {
            DB::transaction(function () use ($transaksi) {
                $this->batalkanStok($transaksi);
                $transaksi->delete();
            });
        } catch (StokTidakCukupException $e) {
            return back()->with('gagal', 'Mutasi tidak bisa dihapus. ' . $e->getMessage());
        }

        return redirect()->route('transaksi-mutasi.index')->with('sukses', 'Mutasi berhasil dihapus.');
    }

    // ---------- bantuan ----------

    // barang pindah: keluar dari gudang asal, masuk ke gudang tujuan
    private function simpanDetail(TransaksiMutasi $transaksi, array $items): void
    {
        foreach ($items as $item) {
            $transaksi->detail()->create($item);
            $this->stok->kurangiStok($item['id_barang'], $transaksi->id_gudang_asal, $item['jumlah']);
            $this->stok->tambahStok($item['id_barang'], $transaksi->id_gudang_tujuan, $item['jumlah']);
        }
    }

    // kebalikannya: ambil lagi dari tujuan, kembalikan ke asal
    private function batalkanStok(TransaksiMutasi $transaksi): void
    {
        foreach ($transaksi->detail as $d) {
            $this->stok->kurangiStok($d->id_barang, $transaksi->id_gudang_tujuan, $d->jumlah);
            $this->stok->tambahStok($d->id_barang, $transaksi->id_gudang_asal, $d->jumlah);
        }
    }

    private function header(array $data): array
    {
        return [
            'tanggal'          => $data['tanggal'],
            'id_gudang_asal'   => $data['id_gudang_asal'],
            'id_gudang_tujuan' => $data['id_gudang_tujuan'],
            'ket_mutasi'       => $data['ket_mutasi'] ?? null,
        ];
    }

    private function dataForm(TransaksiMutasi $transaksi, array $items): array
    {
        return [
            'transaksi'    => $transaksi,
            'items'        => $items,
            'daftarGudang' => Gudang::orderBy('nama_gudang')->get(),
            'daftarBarang' => Barang::orderBy('nama')->get(),
        ];
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal'           => ['required', 'date'],
            'id_gudang_asal'    => ['required', 'exists:gudang,id_gudang'],
            'id_gudang_tujuan'  => ['required', 'exists:gudang,id_gudang', 'different:id_gudang_asal'],
            'ket_mutasi'        => ['nullable', 'string', 'max:255'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.id_barang' => ['required', 'distinct', 'exists:barang,id_barang'],
            'items.*.jumlah'    => ['required', 'integer', 'min:1'],
        ], [
            'tanggal.required'           => 'Tanggal wajib diisi.',
            'id_gudang_asal.required'    => 'Gudang asal wajib dipilih.',
            'id_gudang_tujuan.required'  => 'Gudang tujuan wajib dipilih.',
            'id_gudang_tujuan.different' => 'Gudang tujuan harus berbeda dengan gudang asal.',
            'items.required'             => 'Minimal harus ada satu barang.',
            'items.*.id_barang.required' => 'Barang wajib dipilih.',
            'items.*.id_barang.distinct' => 'Barang ini dipilih lebih dari sekali.',
            'items.*.jumlah.required'    => 'Jumlah wajib diisi.',
            'items.*.jumlah.integer'     => 'Jumlah harus angka bulat.',
            'items.*.jumlah.min'         => 'Jumlah minimal 1.',
        ]);
    }
}