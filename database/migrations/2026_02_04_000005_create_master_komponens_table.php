<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_komponens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_output_id')->constrained('master_sub_outputs')->onDelete('cascade');
            $table->string('kode_komponen');
            $table->text('uraian_komponen');
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();
            
            $table->unique(['sub_output_id', 'kode_komponen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_komponens');
    }
};