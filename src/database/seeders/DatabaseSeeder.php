<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Gudang;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator', 
            'username' => 'admin', 
            'password' => 'admin123',
            'level' => 'admin',
        ]);
        User::create([
            'name' => 'Karyawan Gudang',
            'username' => 'karyawan',
            'password' => 'karyawan123',
            'level' => 'karyawan',
        ]);
        User::create([
            'name' => 'Pemilik',
            'username' => 'pemilik',
            'password' => 'pemilik123',
            'level' => 'pemilik',
        ]);

        foreach (['Bahan Minuman', 'Bahan Makanan', 'Sirup'] as $nama)
            {
                Kategori::create(['nama_kategori' => $nama]);
            }

        Gudang::create([
            'nama_gudang' => 'Gudang DC', 
            'lokasi' => 'gans 1',
        ]);
        Gudang::create([
            'nama_gudang' => 'Gudang Display',
            'lokasi' => 'gans 1',
        ]);

    }
}
