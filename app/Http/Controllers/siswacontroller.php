<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class siswacontroller extends Controller
{
    public function siswatampil(){
        $siswa=DB::table('tb_siswa')->get();

        return view('/siswa/index',['datasiswa'=>$siswa]);
    }
    public function tambah()
    {
        return view('siswa/tambah');
    }

    public function store(Request $request)
    {
        // insert data ke table tb_siswa
        DB::table('tb_siswa')->insert([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp]
        );

        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    public function edit($id)
    { 
        $siswa = DB::table('tb_siswa')->where('id',$id)->get(); 

        return view('/siswa/edit',['datasiswa' => $siswa]);
    }

    // update data siswa
    public function update(Request $request)
    {
        // update data siswa
        DB::table('tb_siswa')->where('id',$request->id)->update([

            'nis' => $request->nis,
            'namasiswa' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp
        ]);

        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }

    // method untuk hapus data siswa
    public function hapus($id)
    {
        // menghapus data siswa berdasarkan id yang dipilih
        DB::table('tb_siswa')->where('id',$id)->delete();
        
        // alihkan halaman ke halaman siswa
        return redirect('/siswa');
    }
}