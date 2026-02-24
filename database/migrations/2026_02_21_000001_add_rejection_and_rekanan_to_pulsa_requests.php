<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRejectionAndRekananToPulsaRequests extends Migration
{
    public function up()
    {
        Schema::table('pulsa_requests', function (Blueprint $table) {
            // Hapus 'after' karena kolom notes mungkin tidak ada
            $table->text('alasan_penolakan')->nullable();
            $table->unsignedBigInteger('rekanan_id')->nullable();
            $table->string('rekanan_nama')->nullable();
            $table->text('rekanan_alamat')->nullable();
            $table->string('rekanan_penanggung_jawab')->nullable();
            
            $table->foreign('rekanan_id')->references('id')->on('dipas')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('pulsa_requests', function (Blueprint $table) {
            $table->dropForeign(['rekanan_id']);
            $table->dropColumn([
                'alasan_penolakan',
                'rekanan_id',
                'rekanan_nama',
                'rekanan_alamat',
                'rekanan_penanggung_jawab'
            ]);
        });
    }
}