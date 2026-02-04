<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Faker\Factory as Faker;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // // insert data ke table siswa 
        // DB::table('tb_siswa')->insert([ 
        //     'nis' => 2021001,
        //     'nama' => 'Ahmad', 
        //     'kelas' => 'X RPL A', 
        //     'alamat' => 'Jl. Maharmartanegara', 
        //     'hp' => '0813952233' 
        // ]);


        $datafaker = Faker::create('id_ID'); 
        for($i = 1; $i <= 50; $i++)
        { 
            // insert data ke table siswa menggunakan Faker 
            DB::table('tb_petugas')->insert([ 
                'nip' => $datafaker->randomDigit, 
                'namapetugas' => $datafaker->name, 
                'hppetugas' => $datafaker->numberBetween(8000,9000) ]
            ); 
        }
    }
}
