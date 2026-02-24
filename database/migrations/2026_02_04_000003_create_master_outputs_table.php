<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('master_kegiatans')->onDelete('cascade');
            $table->string('kode_output');
            $table->text('uraian_output');
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();
            
            $table->unique(['kegiatan_id', 'kode_output']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_outputs');
    }
};