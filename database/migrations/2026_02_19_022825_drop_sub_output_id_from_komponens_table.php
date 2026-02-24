<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('master_komponens', function (Blueprint $table) {
            // Cek apakah kolom masih ada sebelum mencoba menghapus
            if (Schema::hasColumn('master_komponens', 'sub_output_id')) {
                // Coba hapus foreign key dengan try-catch
                try {
                    $table->dropForeign(['sub_output_id']);
                } catch (\Exception $e) {
                    // Foreign key mungkin sudah tidak ada, lanjutkan
                }
                
                // Hapus kolom
                $table->dropColumn('sub_output_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_komponens', function (Blueprint $table) {
            if (!Schema::hasColumn('master_komponens', 'sub_output_id')) {
                $table->unsignedBigInteger('sub_output_id')->nullable();
                $table->foreign('sub_output_id')
                      ->references('id')
                      ->on('master_sub_outputs')
                      ->onDelete('set null');
            }
        });
    }
};