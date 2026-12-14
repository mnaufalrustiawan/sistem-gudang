@extends('layouts.app')

@section('title', $gudang->exists ? 'Ubah Gudang' : 'Tambah Gudang')

@section('content')
<h4 class="mb-3">{{ $gudang->exists ? 'Ubah' : 'Tambah' }} Gudang</h4>

<div class="card" style="max-width: 600px">
    <div class="card-body">
        <form method="POST"
              action="{{ $gudang->exists ? route('gudang.update', $gudang) : route('gudang.store') }}">
            @csrf
            @if ($gudang->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nama Gudang</label>
                <input type="text" name="nama_gudang"
                       value="{{ old('nama_gudang', $gudang->nama_gudang) }}"
                       class="form-control @error('nama_gudang') is-invalid @enderror">
                @error('nama_gudang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi <span class="text-muted">(opsional)</span></label>
                <input type="text" name="lokasi"
                       value="{{ old('lokasi', $gudang->lokasi) }}"
                       class="form-control @error('lokasi') is-invalid @enderror">
                @error('lokasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('gudang.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection