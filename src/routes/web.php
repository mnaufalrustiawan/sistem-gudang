<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\Kategori;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

//untuk yang login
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
        Route::resource('kategori', KategoriController::class)->except('show');
        Route::resource('gudang', GudangController::class)->except('show');
        Route::resource('barang', BarangController::class)->except('show');
        Route::resource('user', UserController::class)->except('show');
    });
});