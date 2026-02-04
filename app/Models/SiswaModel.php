<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class SiswaModel extends Model
    {
        protected $table = 'tb_siswa';
        protected $primaryKey = 'idsiswa';
        protected $fillable = [
                                'nis',
                                'namasiswa',
                                'kelas',
                                'alamat',
                                'hpsiswa'
                            ];

        public function hapus($id)
        {
            SiswaModel::where('idsiswa', $id)->delete();
            return redirect('/siswa');
        }
    }
?>