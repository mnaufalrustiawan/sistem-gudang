@extends('layouts.app')

@section('title', $transaksi->exists ? 'Ubah Barang Masuk' : 'Tambah Barang Masuk')

@section('content')
<h4 class="mb-3">{{ $transaksi->exists ? 'Ubah' : 'Tambah' }} Barang Masuk</h4>

<form method="POST"
      action="{{ $transaksi->exists ? route('transaksi-masuk.update', $transaksi) : route('transaksi-masuk.store') }}">
    @csrf
    @if ($transaksi->exists)
        @method('PUT')
    @endif

    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ old('tanggal', $transaksi->tanggal?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal') is-invalid @enderror">
                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Gudang</label>
                <select name="id_gudang" class="form-select @error('id_gudang') is-invalid @enderror">
                    <option value="">-- Pilih gudang --</option>
                    @foreach ($daftarGudang as $g)
                        <option value="{{ $g->id_gudang }}"
                            @selected(old('id_gudang', $transaksi->id_gudang) == $g->id_gudang)>
                            {{ $g->nama_gudang }}
                        </option>
                    @endforeach
                </select>
                @error('id_gudang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-5">
                <label class="form-label">Keterangan <span class="text-muted">(opsional)</span></label>
                <input type="text" name="ket_masuk"
                       value="{{ old('ket_masuk', $transaksi->ket_masuk) }}"
                       class="form-control @error('ket_masuk') is-invalid @enderror">
                @error('ket_masuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    @include('transaksi._items', ['items' => old('items', $items)])

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
