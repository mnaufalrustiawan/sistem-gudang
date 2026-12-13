@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h3>Selamat datang, {{ auth()->user()->name }}</h3>
<p class="text-muted">Anda login sebagai <strong>{{ auth()->user()->level }}</strong></p>

<div class="row g-3 mt-2">
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted">Jumlah Barang</div>
            <div class="fs-3 fw-bold">{{ $jumlahBarang }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted">Jumlah Gudang</div>
            <div class="fs-3 fw-bold">{{ $jumlahGudang }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted">Jumlah Kategori</div>
            <div class="fs-3 fw-bold">{{ $jumlahKategori }}</div>
        </div></div>
    </div>
</div>

@if (auth()->user()->punyaLevel('admin'))
    <a href="/coba-admin" class="btn btn-outline-secondary mt-4">Tes halaman khusus admin</a>
@endif
@endsection