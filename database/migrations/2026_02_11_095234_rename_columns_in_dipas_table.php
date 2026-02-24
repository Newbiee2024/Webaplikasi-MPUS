<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Rename columns
            $table->renameColumn('nomor_dipa', 'produk');
            $table->renameColumn('tanggal_dipa', 'nama_rekanan');
            $table->renameColumn('nama_ppk', 'alamat');
            $table->renameColumn('nip_ppk', 'penanggung_jawab');
        });
    }

    public function down()
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Rollback ke nama lama
            $table->renameColumn('produk', 'nomor_dipa');
            $table->renameColumn('nama_rekanan', 'tanggal_dipa');
            $table->renameColumn('alamat', 'nama_ppk');
            $table->renameColumn('penanggung_jawab', 'nip_ppk');
        });
    }
};