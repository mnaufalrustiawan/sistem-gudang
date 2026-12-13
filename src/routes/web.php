<?php

use App\Http\Controllers\AuthController;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\Kategori;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard', [
            'jumlahBarang' => Barang::count(),
            'jumlahGudang' => Gudang::count(),
            'jumlahKategori' => Kategori::count(),
        ]);
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    //contoh halaman khusus admin, untuk tes hak akses

    Route::middleware('level:admin')->group(function () {
        Route::get('/coba-admin', fn () => 'Halo admin! Halamman ini hanya untuk admin');
    });
});