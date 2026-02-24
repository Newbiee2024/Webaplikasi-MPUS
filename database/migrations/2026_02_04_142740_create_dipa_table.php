<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('dipas', function (Blueprint $table) { // GANTI jadi 'dipas'
        $table->id();
        $table->string('produk');
        $table->string('nama_penyedia');
        $table->text('alamat_penyedia');
        $table->string('nama_penanggung_jawab');
        $table->string('jabatan_penanggung_jawab');
        $table->boolean('status_download')->default(false);
        $table->string('file_path')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Kembalikan kolom lama
            $table->string('nomor_dipa')->nullable();
            $table->string('tahun')->nullable();
            $table->string('nama_paket')->nullable();
            $table->decimal('pagu', 15, 2)->nullable();
            $table->date('tanggal')->nullable();
            $table->string('file')->nullable();
            
            // Hapus kolom baru
            $table->dropColumn([
                'produk', 
                'nama_penyedia', 
                'alamat_penyedia', 
                'nama_penanggung_jawab', 
                'jabatan_penanggung_jawab'
            ]);
        });
    }
};