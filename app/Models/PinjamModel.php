<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamModel extends Model
{
    protected $table = 'tb_pinjam';
    protected $primaryKey = 'idpinjam';
    public $timestamps = false;

    protected $fillable = [
        'idsiswa',
        'idpetugas',
        'waktupinjam'
    ];

    // 🔗 RELASI KE SISWA
    public function relasi_siswa()
    {
        return $this->belongsTo(SiswaModel::class, 'idsiswa', 'idsiswa');
    }

    // 🔗 RELASI KE PETUGAS
    public function relasi_petugas()
    {
        return $this->belongsTo(PetugasModel::class, 'idpetugas', 'idpetugas');
    }

    // 🔗 RELASI KE PINJAM DETAIL
    public function relasi_pinjamdetail()
    {
        return $this->hasMany(PinjamDetailModel::class, 'idpinjam', 'idpinjam');
    }

    public function edit($id)
    {
        $pinjam = \App\Models\PinjamModel::with('relasi_pinjamdetail')
            ->where('idpinjam', $id)
            ->first();

        $siswa   = \App\Models\SiswaModel::all();
        $petugas = \App\Models\PetugasModel::all();
        $buku    = \App\Models\BukuModel::all();

        return view('pinjam.pinjamedit', compact('pinjam', 'siswa', 'petugas', 'buku'));
    }

}