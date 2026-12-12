<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'name',
        'username',
        'password',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',   // otomatis di-hash saat disimpan
        ];
    }

    // cek level, contoh: $user->punyaLevel('admin', 'pemilik')
    public function punyaLevel(string ...$level): bool
    {
        return in_array($this->level, $level, true);
    }

    public function transaksiMasuk()
    {
        return $this->hasMany(TransaksiMasuk::class, 'id_user', 'id_user');
    }

    public function transaksiKeluar()
    {
        return $this->hasMany(TransaksiKeluar::class, 'id_user', 'id_user');
    }

    public function transaksiMutasi()
    {
        return $this->hasMany(TransaksiMutasi::class, 'id_user', 'id_user');
    }

    // opname yang dibuat user ini sebagai petugas
    public function opnameDibuat()
    {
        return $this->hasMany(StokOpname::class, 'id_petugas', 'id_user');
    }

    // opname yang disetujui/ditolak user ini
    public function opnameDisetujui()
    {
        return $this->hasMany(StokOpname::class, 'id_penyetuju', 'id_user');
    }
}