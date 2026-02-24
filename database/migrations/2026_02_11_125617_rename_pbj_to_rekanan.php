<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus tabel pbjs jika ada
        Schema::dropIfExists('rekanans');
        
        // Buat tabel baru dengan nama rekanans
        Schema::create('rekanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_rekanan');
            $table->string('nip')->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rekanans');
        
        // Kembalikan tabel pbjs (jika diperlukan)
        Schema::create('pbjs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ppbj');
            $table->string('nip_ppbj');
            $table->timestamps();
        });
    }
};