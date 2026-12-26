@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Barang Keluar</h4>
    @if (auth()->user()->punyaLevel('admin', 'karyawan'))
        <a href="{{ route('transaksi-keluar.create') }}" class="btn btn-primary">+ Tambah Transaksi</a>
    @endif
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" title="Dari tanggal">
    </div>
    <div class="col-md-3">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" title="Sampai tanggal">
    </div>
    <div class="col-md-4">
        <select name="gudang" class="form-select">
            <option value="">Semua gudang</option>
            @foreach ($daftarGudang as $g)
                <option value="{{ $g->id_gudang }}" @selected(request('gudang') == $g->id_gudang)>
                    {{ $g->nama_gudang }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-outline-secondary">Filter</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px">#</th>
                    <th>Tanggal</th>
                    <th>Gudang</th>
                    <th>Total Barang</th>
                    <th>Dicatat oleh</th>
                    <th>Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarTransaksi as $t)
                    <tr>
                        <td>{{ $daftarTransaksi->firstItem() + $loop->index }}</td>
                        <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $t->gudang->nama_gudang }}</td>
                        <td>{{ $t->total_barang ?? 0 }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td>{{ $t->ket_keluar ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('transaksi-keluar.show', $t) }}" class="btn btn-sm btn-info">Detail</a>
                            @if (auth()->user()->punyaLevel('admin', 'karyawan'))
                                <a href="{{ route('transaksi-keluar.edit', $t) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form method="POST" action="{{ route('transaksi-keluar.destroy', $t) }}" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus transaksi ini? Stok akan dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarTransaksi->links() }}</div>
@endsection