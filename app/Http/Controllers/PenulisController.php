<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class PenulisController extends Controller
    {
        public function penulistampil(){
            $datapenulis = \App\Models\PenulisModel::all();
            return view('penulis.penulistampil', ['penulis' => $datapenulis]);
        }

        public function penulistambah()
    {
        return view('penulis.penulistambah');
    }

        public function penulissimpan(Request $request)
    {
        DB::table('tb_penulis')->insert([
            'namapenulis' => $request->namapenulis,
            'hppenulis'   => $request->hppenulis,
        ]);

        return redirect('/penulis')->with('success', 'Data penulis berhasil ditambahkan 🎉');
    }

    public function penulisedit($id)
    {
        $penulis = \App\Models\PenulisModel::findOrFail($id);
        return view('penulis.penulisedit', compact('penulis'));
    }
    public function update(Request $request, $idpenulis)
    {
        DB::table('tb_penulis')
            ->where('idpenulis', $idpenulis)
            ->update([
                'namapenulis' => $request->namapenulis,
                'hppenulis' => $request->hppenulis,
            ]);

        return redirect('/penulis');
    }

    public function hapus($idpenulis)
        {
            DB::table('tb_penulis')
                ->where('idpenulis', $idpenulis)
                ->delete();

            return redirect('/penulis')->with('success', 'Data penulis berhasil dihapus 🗑️');
        }

    }
?>