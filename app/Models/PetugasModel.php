<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class PetugasModel extends Model
    {
        protected $table = 'tb_petugas';
        protected $primaryKey = 'idpetugas';
        protected $fillable = ['idpetugas', 'nip', 'namapetugas', 'hppetugas' ];
    }
?>