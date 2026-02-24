<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hanya rename jika tabel 'dipa' ada dan 'dipas' belum ada
        if (Schema::hasTable('dipa') && !Schema::hasTable('dipas')) {
            Schema::rename('dipa', 'dipas');
        }
    }

    public function down(): void
    {
        // Rollback: rename kembali
        if (Schema::hasTable('dipas') && !Schema::hasTable('dipa')) {
            Schema::rename('dipas', 'dipa');
        }
    }
};