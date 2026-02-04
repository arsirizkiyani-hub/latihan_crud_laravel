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
        Schema::create('tb_buku', function (Blueprint $table) { 
            $table->increments('idbuku'); 
            $table->string('kodebuku'); 
            $table->string('judulbuku'); 
            $table->integer('stok'); 
            
            $table->unsignedInteger('idpenerbit');
            $table->foreign('idpenerbit')   
            ->references('idpenerbit')
            ->on('tb_penerbit')
            ->cascadeOnDelete()
            ->cascadeOnUpdate();
            
            $table->unsignedInteger('idpenulis');
            $table->foreign('idpenulis')   
            ->references('idpenulis')
            ->on('tb_penulis')
            ->cascadeOnDelete()
            ->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_buku');
    }
};
