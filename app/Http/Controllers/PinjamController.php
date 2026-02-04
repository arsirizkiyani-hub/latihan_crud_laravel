<?php

namespace App\Http\Controllers;

use App\Models\PinjamDetailModel;
use App\Models\PinjamModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PinjamController extends Controller
{
    public function pinjamtampil(){
        $datapinjam = PinjamModel::with([
                                        'relasi_siswa',
                                        'relasi_petugas',
                                        'relasi_pinjamdetail.relasi_buku'
                                    ])->get();

        return view('pinjam.pinjamtampil', ['pinjam' => $datapinjam]);
    }

    public function update(Request $request)
    {
        DB::table('tb_pinjam')
            ->where('idpinjam', $request->idpinjam)
            ->update([
                'idsiswa'     => $request->idsiswa,
                'idpetugas'   => $request->idpetugas,
                'waktupinjam' => $request->waktupinjam
            ]);

        // hapus detail lama
        DB::table('tb_pinjamdetail')
            ->where('idpinjam', $request->idpinjam)
            ->delete();

        // insert ulang buku
        foreach ($request->idbuku as $idbuku) {
            DB::table('tb_pinjamdetail')->insert([
                'idpinjam' => $request->idpinjam,
                'idbuku'   => $idbuku
            ]);
        }

        return redirect('/pinjam')->with('success', 'Data peminjaman berhasil diupdate ✨');
    }

    public function pinjamedit($id)
    {
        $pinjam = \App\Models\PinjamModel::with('relasi_pinjamdetail')
            ->where('idpinjam', $id)
            ->first();

        $siswa   = \App\Models\SiswaModel::all();
        $petugas = \App\Models\PetugasModel::all();
        $buku    = \App\Models\BukuModel::all();

        return view('pinjam.pinjamedit', compact('pinjam', 'siswa', 'petugas', 'buku'));
    }

    public function hapus($id)
    {
        DB::table('tb_pinjamdetail')
            ->where('idpinjam', $id)
            ->delete();

        DB::table('tb_pinjam')
            ->where('idpinjam', $id)
            ->delete();

        return redirect('/pinjam')->with('success', 'Data peminjaman berhasil dihapus 🗑️');
    }

    public function pinjamtambah()
    {
        $siswa   = \App\Models\SiswaModel::all();
        $petugas = \App\Models\PetugasModel::all();
        $buku    = \App\Models\BukuModel::all();

        return view('pinjam.pinjamtambah', compact('siswa', 'petugas', 'buku'));
    }

    public function pinjamsimpan(Request $request)
    {
        $idpinjam = DB::table('tb_pinjam')->insertGetId([
            'idsiswa'     => $request->idsiswa,
            'idpetugas'   => $request->idpetugas,
            'waktupinjam' => $request->waktupinjam
        ]);

        foreach ($request->idbuku as $idbuku) {
            DB::table('tb_pinjamdetail')->insert([
                'idpinjam' => $idpinjam,
                'idbuku'   => $idbuku
            ]);
        }

        return redirect('/pinjam')->with('success', 'Data peminjaman berhasil ditambahkan 📚');
    }

}