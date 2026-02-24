<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_detils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('akun_id')->constrained('master_akuns')->onDelete('cascade');
            $table->text('uraian_detil');
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_detils');
    }
};