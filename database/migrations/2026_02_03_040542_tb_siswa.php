<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
          Schema::create('tb_siswa', function (Blueprint $table) { 
            $table->increments('idsiswa'); 
            $table->string(column: 'namasiswa');
            $table->integer('nis'); 
            $table->string(column: 'kelas');
            $table->string(column: 'alamat');
            $table->string(column: 'hpsiswa');
            $table->timestamps(); 
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_siswa');

    }
};