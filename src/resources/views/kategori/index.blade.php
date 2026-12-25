@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Kategori</h4>
    <a href="{{ route('kategori.create')}}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kategori...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px">#</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Barang</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarKategori as $k)
                    <tr>
                        <td>{{ $k->firstItem() + $loop->index }}</td>   
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->barang_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('kategori.edit', $k)}}" class="btn btn-sm btn-warning">Ubah</a>
                            <form method="POST" action="{{ route('kategori.destroy', $k) }}" class="d-inline" onsubmit="return confirm('yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarKategori->links() }}</div>
@endsection