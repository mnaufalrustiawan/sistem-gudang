<?php

namespace App\Http\Controllers;

use App\Exceptions\StokTidakCukupException;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\TransaksiMasuk;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiMasukController extends Controller
{
    public function __construct(private StokService $stok)
    {
    }

    // cari()
    public function index(Request $request)
    {
        $daftarTransaksi = TransaksiMasuk::with(['gudang', 'user'])
            ->withSum('detail as total_barang', 'jumlah')
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->gudang, fn ($q, $v) => $q->where('id_gudang', $v))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_transaksi_masuk')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi-masuk.index', [
            'daftarTransaksi' => $daftarTransaksi,
            'daftarGudang'    => Gudang::orderBy('nama_gudang')->get(),
        ]);
    }

    // getForm() untuk tambah
    public function create()
    {
        return view('transaksi-masuk.form', $this->dataForm(new TransaksiMasuk(['tanggal' => now()]), [[]]));
    }

    // tambah()
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data, $request) {
            $transaksi = TransaksiMasuk::create($this->header($data) + [
                'id_user' => $request->user()->id_user,
            ]);

            $this->simpanDetail($transaksi, $data['items']);
        });

        return redirect()->route('transaksi-masuk.index')->with('sukses', 'Transaksi masuk berhasil disimpan.');
    }

    public function show(TransaksiMasuk $transaksi)
    {
        $transaksi->load(['gudang', 'user', 'detail.barang.kategori']);

        return view('transaksi-masuk.show', compact('transaksi'));
    }

    // getForm() untuk ubah
    public function edit(TransaksiMasuk $transaksi)
    {
        $items = $transaksi->detail
            ->map(fn ($d) => ['id_barang' => $d->id_barang, 'jumlah' => $d->jumlah])
            ->all();

        return view('transaksi-masuk.form', $this->dataForm($transaksi, $items));
    }

    // ubah(): balikkan stok lama -> hapus detail lama -> simpan detail baru
    public function update(Request $request, TransaksiMasuk $transaksi)
    {
        $data = $this->validasi($request);

        try {
            DB::transaction(function () use ($transaksi, $data) {
                $this->batalkanStok($transaksi);   // pakai gudang & detail yang LAMA
                $transaksi->detail()->delete();

                $transaksi->update($this->header($data));
                $this->simpanDetail($transaksi, $data['items']);
            });
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->with('gagal', 'Transaksi tidak bisa diubah. ' . $e->getMessage());
        }

        return redirect()->route('transaksi-masuk.index')->with('sukses', 'Transaksi masuk berhasil diubah.');
    }

    // hapus(): balikkan stok -> hapus (detail ikut terhapus karena cascade)
    public function destroy(TransaksiMasuk $transaksi)
    {
        try {
            DB::transaction(function () use ($transaksi) {
                $this->batalkanStok($transaksi);
                $transaksi->delete();
            });
        } catch (StokTidakCukupException $e) {
            return back()->with('gagal', 'Transaksi tidak bisa dihapus. ' . $e->getMessage());
        }

        return redirect()->route('transaksi-masuk.index')->with('sukses', 'Transaksi masuk berhasil dihapus.');
    }

    // ---------- bantuan ----------

    private function simpanDetail(TransaksiMasuk $transaksi, array $items): void
    {
        foreach ($items as $item) {
            $transaksi->detail()->create($item);
            $this->stok->tambahStok($item['id_barang'], $transaksi->id_gudang, $item['jumlah']);
        }
    }

    private function batalkanStok(TransaksiMasuk $transaksi): void
    {
        foreach ($transaksi->detail as $d) {
            $this->stok->kurangiStok($d->id_barang, $transaksi->id_gudang, $d->jumlah);
        }
    }

    private function header(array $data): array
    {
        return [
            'tanggal'   => $data['tanggal'],
            'id_gudang' => $data['id_gudang'],
            'ket_masuk' => $data['ket_masuk'] ?? null,
        ];
    }

    private function dataForm(TransaksiMasuk $transaksi, array $items): array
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
            'ket_masuk'         => ['nullable', 'string', 'max:255'],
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