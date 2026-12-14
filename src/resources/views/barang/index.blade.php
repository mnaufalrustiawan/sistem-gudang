@extends('layouts.app')

@section('title', 'Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Barang</h4>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama barang...">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($daftarKategori as $k)
                <option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px">#</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Total Stok</th>
                    <th>Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarBarang as $b)
                    <tr>
                        <td>{{ $daftarBarang->firstItem() + $loop->index }}</td>
                        <td>{{ $b->nama }}</td>
                        <td>{{ $b->kategori->nama_kategori }}</td>
                        <td>{{ $b->total_stok ?? 0 }}</td>
                        <td>{{ $b->ket ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('barang.edit', $b) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form method="POST" action="{{ route('barang.destroy', $b) }}" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarBarang->links() }}</div>
@endsection