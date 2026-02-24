<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pulsa_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nomor_telepon');
            $table->decimal('jumlah_pulsa', 15, 2);
            $table->string('provider');
            $table->text('alasan_permintaan');
            $table->enum('status', [
                'draft', 
                'diajukan', 
                'diproses', 
                'disetujui', 
                'ditolak', 
                'selesai'
            ])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('catatan_pengadaan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pulsa_requests');
    }
};