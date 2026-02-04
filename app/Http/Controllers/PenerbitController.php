<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class PenerbitController extends Controller
    {
        public function penerbittampil(){
            $datapenerbit = \App\Models\PenerbitModel::all();
            return view('penerbit.penerbittampil', ['penerbit' => $datapenerbit]);
        }

        public function penerbittambah()
    {
        return view('penerbit.penerbittambah');
    }

        public function penerbitsimpan(Request $request)
    {
        DB::table('tb_penerbit')->insert([
            'namapenerbit' => $request->namapenerbit,
            'kota'   => $request->kota,
            'isbn'   => $request->isbn,
        ]);

        return redirect('/penerbit')->with('success', 'Data penerbit berhasil ditambahkan 🎉');
    }

    public function penerbitedit($id)
    {
        $penerbit = \App\Models\PenerbitModel::findOrFail($id);
        return view('penerbit.penerbitedit', compact('penerbit'));
    }
    public function update(Request $request, $idpenerbit)
    {
        DB::table('tb_penerbit')
            ->where('idpenerbit', $idpenerbit)
            ->update([
                'namapenerbit' => $request->namapenerbit,
                'kota' => $request->kota,
                'isbn' => $request->isbn,
            ]);

        return redirect('/penerbit');
    }

    public function hapus($idpenerbit)
        {
            DB::table('tb_penerbit')
                ->where('idpenerbit', $idpenerbit)
                ->delete();

            return redirect('/penerbit')->with('success', 'Data penerbit berhasil dihapus 🗑️');
        }
    }
?>