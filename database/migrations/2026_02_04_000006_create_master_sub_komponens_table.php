<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_sub_komponens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komponen_id')->constrained('master_komponens')->onDelete('cascade');
            $table->string('kode_sub_komponen');
            $table->text('uraian_sub_komponen');
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();
            
            $table->unique(['komponen_id', 'kode_sub_komponen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_sub_komponens');
    }
};