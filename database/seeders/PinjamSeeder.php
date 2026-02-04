<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PinjamSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        $siswaIds   = DB::table('tb_siswa')->pluck('idsiswa')->toArray();
        $petugasIds = DB::table('tb_petugas')->pluck('idpetugas')->toArray();
        $bukuIds    = DB::table('tb_buku')->pluck('idbuku')->toArray();

        for ($i = 0; $i < 10; $i++) {

            $idpinjam = DB::table('tb_pinjam')->insertGetId([
                'idsiswa'     => $faker->randomElement($siswaIds),
                'idpetugas'   => $faker->randomElement($petugasIds),
                'waktupinjam' => $faker->dateTimeThisMonth()
            ]);

            $jumlahBuku = rand(1, min(3, count($bukuIds)));

            foreach ($faker->randomElements($bukuIds, $jumlahBuku) as $idbuku) {
                DB::table('tb_pinjamdetail')->insert([
                    'idpinjam' => $idpinjam,
                    'idbuku'   => $idbuku
                ]);
            }
        }
    }
}