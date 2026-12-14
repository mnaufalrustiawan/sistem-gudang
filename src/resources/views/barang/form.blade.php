@extends('layouts.app')

@section('title', $barang->exists ? 'Ubah Barang' : 'Tambah Barang')

@section('content')
<h4 class="mb-3">{{ $barang->exists ? 'Ubah' : 'Tambah' }} Barang</h4>

<div class="card" style="max-width: 600px">
    <div class="card-body">
        <form method="POST"
              action="{{ $barang->exists ? route('barang.update', $barang) : route('barang.store') }}">
            @csrf
            @if ($barang->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($daftarKategori as $k)
                        <option value="{{ $k->id_kategori }}"
                            @selected(old('id_kategori', $barang->id_kategori) == $k->id_kategori)>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama" value="{{ old('nama', $barang->nama) }}"
                       class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan <span class="text-muted">(opsional)</span></label>
                <textarea name="ket" rows="3"
                          class="form-control @error('ket') is-invalid @enderror">{{ old('ket', $barang->ket) }}</textarea>
                @error('ket')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection