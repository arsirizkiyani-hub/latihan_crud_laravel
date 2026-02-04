<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    
    class GuruController extends Controller
    {
        public function gurutampil($nama)
        {
            return $nama;
        }

        public function formulir()
        { 
            return view('guru/guru_formulir'); 
        }

        public function proses(Request $request){
            $nama = $request->input('nama');
            $alamat = $request->input('alamat');

            return "Nama : ".$nama.", Alamat : ".$alamat;
        }
    }
?>