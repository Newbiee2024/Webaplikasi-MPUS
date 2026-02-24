<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip')->nullable()->after('email');
            $table->string('jabatan')->nullable()->after('nip');
            $table->string('unit_kerja')->nullable()->after('jabatan');
            $table->string('nomor_hp')->nullable()->after('unit_kerja');
            
            // TAMBAHKAN INI:
            $table->string('username')->nullable()->unique()->after('email');
            $table->enum('role', ['admin', 'user'])->default('user')->after('jabatan');
            $table->boolean('download_status')->default(false)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nip', 
                'jabatan', 
                'unit_kerja', 
                'nomor_hp',
                'username',
                'role',
                'download_status'
            ]);
        });
    }
};