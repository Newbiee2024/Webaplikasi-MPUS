<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('master_sub_komponens', function (Blueprint $table) {
            $table->dropForeign(['komponen_id']); // Hapus foreign key jika ada
            $table->dropColumn('komponen_id');
        });
    }

    public function down()
    {
        Schema::table('master_sub_komponens', function (Blueprint $table) {
            $table->unsignedBigInteger('komponen_id')->nullable();
            $table->foreign('komponen_id')->references('id')->on('master_komponens');
        });
    }
};