<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class SiswaController02 extends Controller
    {
        public function siswatampil2(){
            $datasiswa = \App\Models\SiswaModel::all();
            return view('siswa/siswatampil', ['siswa' => $datasiswa]);
        }
        public function tambah()
    {
        return view('siswa/tambah');
    }

    public function simpan(Request $request)
    {
        DB::table('tb_siswa')->insert([
            'namasiswa' => $request->namasiswa,
            'nis'       => $request->nis,
            'kelas'     => $request->kelas,
            'alamat'    => $request->alamat,
            'hpsiswa'   => $request->hpsiswa,
        ]);

        return redirect('/siswa2')->with('success', 'Data siswa berhasil ditambahkan 🎉');
    }

    public function edit($id)
    {
        $siswa = \App\Models\SiswaModel::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

            public function update(Request $request, $id)
        {
            $siswa = \App\Models\SiswaModel::findOrFail($id);

            $siswa->update([
                'namasiswa' => $request->namasiswa,
                'nis'       => $request->nis,
                'kelas'     => $request->kelas,
                'alamat'    => $request->alamat,
                'hpsiswa'   => $request->hpsiswa,
            ]);

            return redirect('/siswa2')->with('success', 'Data siswa berhasil diupdate ✨');
        }

        public function hapus($idsiswa)
        {
            DB::table('tb_siswa')
                ->where('idsiswa', $idsiswa)
                ->delete();

            return redirect('/siswa2')->with('success', 'Data siswa berhasil dihapus 🗑️');
        }
    }
?>