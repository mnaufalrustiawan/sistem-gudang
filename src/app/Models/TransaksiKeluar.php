<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKeluar extends Model
{
    protected $table = 'transaksi_keluar';
    protected $primaryKey = 'id_transaksi_keluar';
    protected $fillable = ['tanggal', 'id_gudang', 'id_user', 'ket_keluar'];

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
        return $this->hasMany(DetailKeluar::class, 'id_transaksi_keluar', 'id_transaksi_keluar');   
    }


}
