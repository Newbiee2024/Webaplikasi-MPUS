<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Pastikan tabel master_sub_komponens ada
        if (!Schema::hasTable('master_sub_komponens')) {
            return; // Jika tabel belum ada, skip
        }

        // Tambahkan kolom jika belum ada
        if (!Schema::hasColumn('master_akuns', 'sub_komponen_id')) {
            Schema::table('master_akuns', function (Blueprint $table) {
                $table->unsignedBigInteger('sub_komponen_id')->nullable()->after('id');
            });
        }

        // Cari sub komponen pertama yang ada
        $subKomponen = DB::table('master_sub_komponens')->first();
        
        if ($subKomponen) {
            // Update semua akun dengan sub komponen pertama
            DB::table('master_akuns')
                ->whereNull('sub_komponen_id')
                ->update(['sub_komponen_id' => $subKomponen->id]);
        }
        
        // Setelah semua akun memiliki sub_komponen_id, tambahkan foreign key
        Schema::table('master_akuns', function (Blueprint $table) {
            $table->foreign('sub_komponen_id')
                  ->references('id')
                  ->on('master_sub_komponens')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });
    }

    public function down()
    {
        // Hapus foreign key constraint
        Schema::table('master_akuns', function (Blueprint $table) {
            $table->dropForeign(['sub_komponen_id']);
            $table->dropColumn('sub_komponen_id');
        });
    }
};