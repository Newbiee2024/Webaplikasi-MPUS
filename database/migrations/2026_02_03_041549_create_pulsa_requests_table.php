<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pulsa_requests', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat_permintaan')->nullable();
            $table->foreignId('program_id')->constrained('master_programs');
            $table->foreignId('kegiatan_id')->constrained('master_kegiatans');
            $table->foreignId('output_id')->constrained('master_outputs');
            $table->foreignId('sub_output_id')->constrained('master_sub_outputs');
            $table->foreignId('komponen_id')->constrained('master_komponens');
            $table->foreignId('sub_komponen_id')->constrained('master_sub_komponens');
            $table->foreignId('akun_id')->constrained('master_akuns');
            $table->foreignId('detil_id')->constrained('master_detils');
            $table->integer('jumlah_nomor');
            $table->decimal('nilai_per_nomor', 15, 2);
            $table->decimal('total_nilai', 15, 2);
            $table->foreignId('user_id')->constrained('users');
            $table->enum('status', ['draft', 'diajukan', 'pending', 'approved', 'rejected', 'processed'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pulsa_requests');
    }
};