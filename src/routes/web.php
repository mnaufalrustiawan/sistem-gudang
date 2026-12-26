<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiMutasiController;
use App\Http\Controllers\UserController;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\Kategori;
use Illuminate\Support\Facades\Route;

// hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard', [
            'jumlahBarang'   => Barang::count(),
            'jumlahGudang'   => Gudang::count(),
            'jumlahKategori' => Kategori::count(),
        ]);
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // master data: khusus admin
    Route::middleware('level:admin')->group(function () {
        Route::resource('kategori', KategoriController::class)->except('show');
        Route::resource('gudang', GudangController::class)->except('show');
        Route::resource('barang', BarangController::class)->except('show');
        Route::resource('user', UserController::class)->except('show');
    });

    // transaksi: tambah / ubah / hapus -> admin & karyawan
    // (didaftarkan LEBIH DULU supaya URL /create tidak dianggap sebagai /{id})
    Route::middleware('level:admin,karyawan')->group(function () {
        Route::resource('transaksi-masuk', TransaksiMasukController::class)
            ->except(['index', 'show'])
            ->parameters(['transaksi-masuk' => 'transaksi']);

        Route::resource('transaksi-keluar', TransaksiKeluarController::class)
            ->except(['index', 'show'])
            ->parameters(['transaksi-keluar' => 'transaksi']);

        Route::resource('transaksi-mutasi', TransaksiMutasiController::class)
            ->except(['index', 'show'])
            ->parameters(['transaksi-mutasi' => 'transaksi']);
    });

    // transaksi: lihat daftar & detail -> semua level
    Route::resource('transaksi-masuk', TransaksiMasukController::class)
        ->only(['index', 'show'])
        ->parameters(['transaksi-masuk' => 'transaksi']);

    Route::resource('transaksi-keluar', TransaksiKeluarController::class)
        ->only(['index', 'show'])
        ->parameters(['transaksi-keluar' => 'transaksi']);

    Route::resource('transaksi-mutasi', TransaksiMutasiController::class)
        ->only(['index', 'show'])
        ->parameters(['transaksi-mutasi' => 'transaksi']);
});