<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $faker = Faker::create();

        // ambil ID penerbit & penulis yang sudah ada
        $idPenerbit = DB::table('tb_penerbit')->pluck('idpenerbit')->toArray();
        $idPenulis  = DB::table('tb_penulis')->pluck('idpenulis')->toArray();

        DB::table('tb_buku')->insert([
            'kodebuku'   => strtoupper($faker->bothify('???###')),
            'judulbuku'  => $faker->sentence(3),
            'stok'       => $faker->numberBetween(1, 50),
            'idpenerbit' => $faker->randomElement($idPenerbit),
            'idpenulis'  => $faker->randomElement($idPenulis),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}