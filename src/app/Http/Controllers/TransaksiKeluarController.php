<?php

namespace App\Http\Controllers;

use App\Exceptions\StokTidakCukupException;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\TransaksiKeluar;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiKeluarController extends Controller
{
    public function __construct(private StokService $stok)
    {
    }

    public function index(Request $request)
    {
        $daftarTransaksi = TransaksiKeluar::with(['gudang', 'user'])
            ->withSum('detail as total_barang', 'jumlah')
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->gudang, fn ($q, $v) => $q->where('id_gudang', $v))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_transaksi_keluar')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi-keluar.index', [
            'daftarTransaksi' => $daftarTransaksi,
            'daftarGudang'    => Gudang::orderBy('nama_gudang')->get(),
        ]);
    }

    public function create()
    {
        return view('transaksi-keluar.form', $this->dataForm(new TransaksiKeluar(['tanggal' => now()]), [[]]));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        try {
            DB::transaction(function () use ($data, $request) {
                $transaksi = TransaksiKeluar::create($this->header($data) + [
                    'id_user' => $request->user()->id_user,
                ]);

                $this->simpanDetail($transaksi, $data['items']);
            });
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->with('gagal', $e->getMessage());
        }

        return redirect()->route('transaksi-keluar.index')->with('sukses', 'Transaksi keluar berhasil disimpan.');
    }

    public function show(TransaksiKeluar $transaksi)
    {
        $transaksi->load(['gudang', 'user', 'detail.barang.kategori']);

        return view('transaksi-keluar.show', compact('transaksi'));
    }

    public function edit(TransaksiKeluar $transaksi)
    {
        $items = $transaksi->detail
            ->map(fn ($d) => ['id_barang' => $d->id_barang, 'jumlah' => $d->jumlah])
            ->all();

        return view('transaksi-keluar.form', $this->dataForm($transaksi, $items));
    }

    public function update(Request $request, TransaksiKeluar $transaksi)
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
            return back()->withInput()->with('gagal', 'Transaksi tidak bisa diubah. ' . $e->getMessage());
        }

        return redirect()->route('transaksi-keluar.index')->with('sukses', 'Transaksi keluar berhasil diubah.');
    }

    public function destroy(TransaksiKeluar $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            $this->batalkanStok($transaksi);   // barang dikembalikan ke gudang
            $transaksi->delete();
        });

        return redirect()->route('transaksi-keluar.index')->with('sukses', 'Transaksi keluar berhasil dihapus.');
    }

    // ---------- bantuan ----------

    private function simpanDetail(TransaksiKeluar $transaksi, array $items): void
    {
        foreach ($items as $item) {
            $transaksi->detail()->create($item);
            $this->stok->kurangiStok($item['id_barang'], $transaksi->id_gudang, $item['jumlah']);
        }
    }

    private function batalkanStok(TransaksiKeluar $transaksi): void
    {
        foreach ($transaksi->detail as $d) {
            $this->stok->tambahStok($d->id_barang, $transaksi->id_gudang, $d->jumlah);
        }
    }

    private function header(array $data): array
    {
        return [
            'tanggal'    => $data['tanggal'],
            'id_gudang'  => $data['id_gudang'],
            'ket_keluar' => $data['ket_keluar'] ?? null,
        ];
    }

    private function dataForm(TransaksiKeluar $transaksi, array $items): array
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
            'id_gudang'         => ['required', 'exists:gudang,id_gudang'],
            'ket_keluar'        => ['nullable', 'string', 'max:255'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.id_barang' => ['required', 'distinct', 'exists:barang,id_barang'],
            'items.*.jumlah'    => ['required', 'integer', 'min:1'],
        ], [
            'tanggal.required'           => 'Tanggal wajib diisi.',
            'id_gudang.required'         => 'Gudang wajib dipilih.',
            'items.required'             => 'Minimal harus ada satu barang.',
            'items.*.id_barang.required' => 'Barang wajib dipilih.',
            'items.*.id_barang.distinct' => 'Barang ini dipilih lebih dari sekali.',
            'items.*.jumlah.required'    => 'Jumlah wajib diisi.',
            'items.*.jumlah.integer'     => 'Jumlah harus angka bulat.',
            'items.*.jumlah.min'         => 'Jumlah minimal 1.',
        ]);
    }
}