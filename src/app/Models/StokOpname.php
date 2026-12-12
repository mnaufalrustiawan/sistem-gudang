<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokOpname extends Model
{
    protected $table = 'stok_opname';
    protected $primaryKey = 'id_stok_opname';
    protected $fillable = 
    [
        'tanggal',
        'id_gudang',
        'id_petugas',
        'id_penyetuju',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function bisaDiedit(): bool 
    {
        return $this->status === 'draft';
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'id_gudang', 'id_gudang');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'id_penyetuju', 'id_user');
    }
    public function detail()
    {
        return $this->hasMany(DetailOpname::class, 'id_opname', 'id_stok_opname');
    }
}
