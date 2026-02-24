<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_sub_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('output_id')->constrained('master_outputs')->onDelete('cascade');
            $table->string('kode_sub_output');
            $table->text('uraian_sub_output');
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();
            
            $table->unique(['output_id', 'kode_sub_output']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_sub_outputs');
    }
};