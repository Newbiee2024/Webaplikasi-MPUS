<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_sub_komponens', function (Blueprint $table) {
            // Ubah kolom komponen_id menjadi nullable
            if (Schema::hasColumn('master_sub_komponens', 'komponen_id')) {
                $table->unsignedBigInteger('komponen_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('master_sub_komponens', function (Blueprint $table) {
            // Kembalikan ke NOT NULL (hati-hati dengan data yang sudah ada)
            if (Schema::hasColumn('master_sub_komponens', 'komponen_id')) {
                $table->unsignedBigInteger('komponen_id')->nullable(false)->change();
            }
        });
    }
};