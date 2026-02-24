<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix untuk tabel dipas
        $maxId = DB::table('dipas')->max('id');
        DB::statement("ALTER TABLE dipas AUTO_INCREMENT = " . ($maxId + 1));
        
        // Fix untuk tabel users
        $maxId = DB::table('users')->max('id');
        DB::statement("ALTER TABLE users AUTO_INCREMENT = " . ($maxId + 1));
        
        // Fix untuk tabel pbjs
        $maxId = DB::table('pbjs')->max('id');
        DB::statement("ALTER TABLE pbjs AUTO_INCREMENT = " . ($maxId + 1));
    }

    public function down(): void
    {
        // Tidak perlu rollback
    }
};