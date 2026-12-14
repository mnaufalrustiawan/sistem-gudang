@extends('layouts.app')

@section('title', 'Gudang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Gudang</h4>
    <a href="{{ route('gudang.create') }}" class="btn btn-primary">+ Tambah Gudang</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama gudang atau lokasi...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px">#</th>
                    <th>Nama Gudang</th>
                    <th>Lokasi</th>
                    <th>Total Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarGudang as $g)
                    <tr>
                        <td>{{ $daftarGudang->firstItem() + $loop->index }}</td>
                        <td>{{ $g->nama_gudang }}</td>
                        <td>{{ $g->lokasi ?? '-' }}</td>
                        <td>{{ $g->total_stok ?? 0 }}</td>
                        <td class="text-end">
                            <a href="{{ route('gudang.edit', $g) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form method="POST" action="{{ route('gudang.destroy', $g) }}" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarGudang->links() }}</div>
@endsection