<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiMasuk extends Model
{
    protected $table = 'transaksi_masuk';
    protected $primaryKey = 'id_transaksi_masuk';
    protected $fillable = ['tanggal', 'id_gudang', 'id_user', 'ket_masuk'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'id_gudang', 'id_gudang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function detail()
    {
        return $this->hasMany(DetailMasuk::class, 'id_transaksi_masuk', 'id_transaksi_masuk');
    }
}
