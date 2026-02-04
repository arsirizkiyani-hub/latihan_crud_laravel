<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class PetugasController extends Controller
    {
        public function petugastampil(){
            $datapetugas = \App\Models\PetugasModel::all();
            return view('petugas.petugastampil', ['petugas' => $datapetugas]);
        }

        public function petugastambah()
    {
        return view('petugas.petugastambah');
    }

        public function petugassimpan(Request $request)
    {
        DB::table('tb_petugas')->insert([
            'namapetugas' => $request->namapetugas,
            'nip'       => $request->nip,
            'hppetugas'   => $request->hppetugas,
        ]);

        return redirect('/petugas')->with('success', 'Data petugas berhasil ditambahkan 🎉');
    }

    public function petugasedit($id)
    {
        $petugas = \App\Models\PetugasModel::findOrFail($id);
        return view('petugas.petugasedit', compact('petugas'));
    }
    public function update(Request $request, $idpetugas)
    {
        DB::table('tb_petugas')
            ->where('idpetugas', $idpetugas)
            ->update([
                'nip' => $request->nip,
                'namapetugas' => $request->namapetugas,
                'hppetugas' => $request->hppetugas,
            ]);

        return redirect('/petugas');
    }

    public function hapus($idpetugas)
        {
            DB::table('tb_petugas')
                ->where('idpetugas', $idpetugas)
                ->delete();

            return redirect('/petugas')->with('success', 'Data petugas berhasil dihapus 🗑️');
        }

    }
?>