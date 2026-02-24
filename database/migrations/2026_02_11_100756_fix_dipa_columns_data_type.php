<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Ubah tipe data kolom yang masih DATE menjadi STRING
            $table->string('nama_rekanan')->change();
            $table->text('alamat')->nullable()->change();
            $table->string('penanggung_jawab')->change();
            $table->string('produk')->change();
        });
    }

    public function down()
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Kembalikan ke tipe semula (HATI-HATI: ini akan menghapus data)
            $table->date('nama_rekanan')->change();
            $table->string('alamat')->change();
            $table->string('penanggung_jawab')->change();
            $table->string('nomor_dipa')->change();
        });
    }
};