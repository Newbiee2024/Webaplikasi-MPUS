<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_akuns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_komponen_id')->constrained('master_sub_komponens')->onDelete('cascade');
            $table->string('kode_akun');
            $table->text('uraian_akun');
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();
            
            $table->unique(['sub_komponen_id', 'kode_akun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_akuns');
    }
};