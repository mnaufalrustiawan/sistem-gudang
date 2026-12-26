@extends('layouts.app')

@section('title', $transaksi->exists ? 'Ubah Mutasi' : 'Tambah Mutasi')

@section('content')
<h4 class="mb-3">{{ $transaksi->exists ? 'Ubah' : 'Tambah' }} Mutasi Barang</h4>

<form method="POST"
      action="{{ $transaksi->exists ? route('transaksi-mutasi.update', $transaksi) : route('transaksi-mutasi.store') }}">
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

            <div class="col-md-3">
                <label class="form-label">Gudang Asal</label>
                <select name="id_gudang_asal" class="form-select @error('id_gudang_asal') is-invalid @enderror">
                    <option value="">-- Pilih gudang --</option>
                    @foreach ($daftarGudang as $g)
                        <option value="{{ $g->id_gudang }}"
                            @selected(old('id_gudang_asal', $transaksi->id_gudang_asal) == $g->id_gudang)>
                            {{ $g->nama_gudang }}
                        </option>
                    @endforeach
                </select>
                @error('id_gudang_asal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Gudang Tujuan</label>
                <select name="id_gudang_tujuan" class="form-select @error('id_gudang_tujuan') is-invalid @enderror">
                    <option value="">-- Pilih gudang --</option>
                    @foreach ($daftarGudang as $g)
                        <option value="{{ $g->id_gudang }}"
                            @selected(old('id_gudang_tujuan', $transaksi->id_gudang_tujuan) == $g->id_gudang)>
                            {{ $g->nama_gudang }}
                        </option>
                    @endforeach
                </select>
                @error('id_gudang_tujuan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Keterangan <span class="text-muted">(opsional)</span></label>
                <input type="text" name="ket_mutasi"
                       value="{{ old('ket_mutasi', $transaksi->ket_mutasi) }}"
                       class="form-control @error('ket_mutasi') is-invalid @enderror">
                @error('ket_mutasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    @include('transaksi._items', ['items' => old('items', $items)])

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('transaksi-mutasi.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection