<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('master_akuns', function (Blueprint $table) {
            // Hapus foreign key
            $table->dropForeign(['sub_komponen_id']);
            // Hapus kolom
            $table->dropColumn('sub_komponen_id');
        });
    }

    public function down()
    {
        Schema::table('master_akuns', function (Blueprint $table) {
            // Tambah kembali kolom dengan nullable
            $table->foreignId('sub_komponen_id')->nullable()->constrained('master_sub_komponens');
        });
    }
};