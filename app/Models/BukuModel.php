<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuModel extends Model
{
    protected $table = 'tb_buku';
    protected $primaryKey = 'idbuku';
    protected $fillable = [
                            'idbuku',
                            'kodebuku',
                            'judulbuku',
                            'stok',
                            'idpenerbit',
                            'idpenulis'
                        ];

    //Relasi ke penulis
    public function relasi_penulis(){
        return $this->belongsTo(PenulisModel::class,'idpenulis','idpenulis');
    }

    //relasi ke penerbit
    public function relasi_penerbit(){
        return $this->belongsTo(PenerbitModel::class,'idpenerbit','idpenerbit');
    }

    //relasi ke table pinjam detail
    public function relasi_pinjamdetail(){
        return $this->hasMany(PinjamDetailModel::class,'idbuku','idbuku');
    }
}