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
        Schema::create('tb_pinjamdetail', function (Blueprint $table) { 
            $table->increments('idpinjamdetail'); 


            $table->unsignedInteger('idpinjam');
            $table->foreign('idpinjam')   
            ->references('idpinjam')
            ->on('tb_pinjam')
            ->cascadeOnDelete()
            ->cascadeOnUpdate();
            
            $table->unsignedInteger('idbuku');
            $table->foreign('idbuku')   
            ->references('idbuku')
            ->on('tb_buku')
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
        Schema::dropIfExists('tb_pinjamdetail');
    }
};
