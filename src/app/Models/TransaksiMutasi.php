<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiMutasi extends Model
{
    protected $table = 'transaksi_mutasi';
    protected $primaryKey = 'id_transaksi_mutasi';
    protected $fillable = 
    [ 
        'tanggal', 
        'id_gudang_asal', 
        'id_gudang_tujuan', 
        'id_user', 
        'ket_mutasi',
    ];

    protected function casts(): array 
    {
        return ['tanggal' => 'date'];
    }

    public function gudangAsal()
    {
        return $this->belongsTo(Gudang::class, 'id_gudang_asal', 'id_gudang');
    }

    public function gudangTujuan()
    {
        return $this->belongsTo(Gudang::class, 'id_gudang_tujuan', 'id_gudang');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function detail()
    {
        return $this->hasMany(DetailMutasi::class, 'id_transaksi_mutasi', 'id_transaksi_mutasi');
    }

    
}
