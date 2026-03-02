<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dipas', function (Blueprint $table) {
            // Rename kolom yang ada sesuai kebutuhan
            $table->renameColumn('nama_rekanan', 'nama_perusahaan');
            
            // Tambahkan kolom baru
            $table->string('nama_rekanan')->after('nama_perusahaan');
            $table->string('jabatan_penanggung_jawab')->nullable()->after('penanggung_jawab');
        });
    }

    public function down(): void
    {
        Schema::table('dipas', function (Blueprint $table) {
            $table->renameColumn('nama_perusahaan', 'nama_rekanan');
            $table->dropColumn(['nama_rekanan', 'jabatan_penanggung_jawab']);
        });
    }
};