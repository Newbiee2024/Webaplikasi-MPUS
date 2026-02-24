// database/migrations/xxxx_xx_xx_xxxxxx_modify_dipa_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyDipaTable extends Migration
{
    public function up()
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Hapus kolom lama
            $table->dropColumn(['produk', 'nama_penyedia', 'alamat_penyedia', 'nama_penanggung_jawab', 'jabatan_penanggung_jawab']);
            
            // Tambah kolom baru untuk DIPA
            $table->string('nomor_dipa')->nullable();
            $table->date('tanggal_dipa')->nullable();
            
            // Tambah kolom untuk PPK
            $table->string('nama_ppk')->nullable();
            $table->string('nip_ppk')->nullable();
        });
    }

    public function down()
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Kembalikan kolom lama
            $table->string('produk')->nullable();
            $table->string('nama_penyedia')->nullable();
            $table->text('alamat_penyedia')->nullable();
            $table->string('nama_penanggung_jawab')->nullable();
            $table->string('jabatan_penanggung_jawab')->nullable();
            
            // Hapus kolom baru
            $table->dropColumn(['nomor_dipa', 'tanggal_dipa', 'nama_ppk', 'nip_ppk']);
        });
    }
}