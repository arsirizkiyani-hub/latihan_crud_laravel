<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\PetugasModel;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function bukutampil(){
        $databuku = \App\Models\BukuModel::all();
        return view('buku.bukutampil', ['buku' => $databuku]);
    }

    public function bukutambah()
    {
        $penerbit = \App\Models\PenerbitModel::all();
        $penulis  = \App\Models\PenulisModel::all();

        return view('buku.bukutambah', compact('penerbit', 'penulis'));
    }


    public function bukusimpan(Request $request)
    {
        DB::table('tb_buku')->insert([
            'kodebuku'   => $request->kodebuku,
            'judulbuku'  => $request->judulbuku,
            'stok'       => $request->stok,
            'idpenerbit' => $request->idpenerbit,
            'idpenulis'  => $request->idpenulis,
        ]);

        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan 📚');
    }


    public function update(Request $request)
    {
        DB::table('tb_buku')
            ->where('idbuku', $request->idbuku)
            ->update([
                'kodebuku' => $request->kodebuku,
                'judulbuku' => $request->judulbuku,
                'stok' => $request->stok,
                'idpenerbit' => $request->idpenerbit,
                'idpenulis' => $request->idpenulis
            ]);

        return redirect('/buku')->with('success', 'Data berhasil diupdate ✨');
    }

    public function hapus($id)
    {
        DB::table('tb_buku')
            ->where('idbuku', $id)
            ->delete();

        return redirect('/buku')->with('success', 'Data berhasil dihapus 🗑️');
    }

    public function bukuedit($id)
    {
        $buku = DB::table('tb_buku')
            ->where('idbuku', $id)
            ->first();

        $penerbit = \App\Models\PenerbitModel::all();
        $penulis  = \App\Models\PenulisModel::all();

        return view('buku.bukuedit', compact('buku', 'penerbit', 'penulis'));
    }

}