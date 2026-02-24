<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('master_programs')->onDelete('cascade');
            $table->string('kode_kegiatan');
            $table->text('uraian_kegiatan');
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();
            
            $table->unique(['program_id', 'kode_kegiatan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_kegiatans');
    }
};