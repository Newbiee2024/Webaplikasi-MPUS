<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pulsa_requests', function (Blueprint $table) {
            $table->string('dokumen_pendukung')->nullable()->after('total_nilai');
        });
    }

    public function down()
    {
        Schema::table('pulsa_requests', function (Blueprint $table) {
            $table->dropColumn('dokumen_pendukung');
        });
    }
};