@extends('layouts.app')

@section('title', 'Detail Barang Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Detail Barang Keluar #{{ $transaksi->id_transaksi_keluar }}</h4>
    <a href="{{ route('transaksi-keluar.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Tanggal</dt>
            <dd class="col-sm-9">{{ $transaksi->tanggal->format('d/m/Y') }}</dd>

            <dt class="col-sm-3">Gudang</dt>
            <dd class="col-sm-9">{{ $transaksi->gudang->nama_gudang }}</dd>

            <dt class="col-sm-3">Dicatat oleh</dt>
            <dd class="col-sm-9">{{ $transaksi->user->name }}</dd>

            <dt class="col-sm-3">Keterangan</dt>
            <dd class="col-sm-9">{{ $transaksi->ket_keluar ?? '-' }}</dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px">#</th>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->detail as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->barang->nama }}</td>
                        <td>{{ $d->barang->kategori->nama_kategori }}</td>
                        <td class="text-end">{{ $d->jumlah }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="3">Total</td>
                    <td class="text-end">{{ $transaksi->detail->sum('jumlah') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection