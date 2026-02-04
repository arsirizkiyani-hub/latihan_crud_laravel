<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamDetailModel extends Model
{
    protected $table = 'tb_pinjamdetail';
    protected $primaryKey = 'idpinjamdetail';
    public $timestamps = false;

    protected $fillable = [
        'idpinjam',
        'idbuku'
    ];

    public function relasi_buku()
    {
        return $this->belongsTo(BukuModel::class, 'idbuku', 'idbuku');
    }
}