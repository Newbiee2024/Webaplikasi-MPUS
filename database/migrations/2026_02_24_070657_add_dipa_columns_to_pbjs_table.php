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
        Schema::table('pbjs', function (Blueprint $table) {
            // Menambahkan kolom nomor_dipa setelah kolom nip
            $table->string('nomor_dipa')->nullable()->after('nip');
            // Menambahkan kolom tanggal_dipa setelah kolom nomor_dipa
            $table->date('tanggal_dipa')->nullable()->after('nomor_dipa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pbjs', function (Blueprint $table) {
            // Menghapus kolom jika rollback
            $table->dropColumn(['nomor_dipa', 'tanggal_dipa']);
        });
    }
};