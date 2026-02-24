<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_akuns', function (Blueprint $table) {
            // Tambah kolom akun sebelum kode_akun
            $table->string('akun')->nullable()->before('kode_akun');
        });
    }

    public function down(): void
    {
        Schema::table('master_akuns', function (Blueprint $table) {
            $table->dropColumn('akun');
        });
    }
};