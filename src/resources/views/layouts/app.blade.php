<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Gudang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

@auth
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Sistem Gudang</a>

        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('transaksi-masuk.index') }}">Masuk</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('transaksi-keluar.index') }}">Keluar</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('transaksi-mutasi.index') }}">Mutasi</a></li>
            @if (auth()->user()->punyaLevel('admin'))
                <li class="nav-item"><a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('gudang.index') }}">Gudang</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('barang.index') }}">Barang</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('user.index') }}">User</a></li>
            @endif
        </ul>

        <div class="d-flex align-items-center gap-3 text-white">
            <span>{{ auth()->user()->name }} ({{ auth()->user()->level }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        </div>
    </div>
</nav>
@endauth

<main class="container pb-5">
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif
    @if (session('gagal'))
        <div class="alert alert-danger">{{ session('gagal') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>