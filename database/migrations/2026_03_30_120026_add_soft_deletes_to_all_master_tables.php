<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Daftar semua tabel master
        $tables = [
            'master_programs',
            'master_kegiatans',
            'master_outputs',
            'master_sub_outputs',
            'master_komponens',
            'master_sub_komponens',
            'master_akuns',
            'master_detils'
        ];
        
        foreach ($tables as $tableName) { // Ganti $table menjadi $tableName
            // Cek apakah tabel sudah memiliki kolom deleted_at
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) { // Gunakan $tableName
                    $table->softDeletes(); // Menambahkan kolom deleted_at
                });
                echo "Added deleted_at to {$tableName}\n";
            }
        }
    }

    public function down()
    {
        $tables = [
            'master_programs',
            'master_kegiatans',
            'master_outputs',
            'master_sub_outputs',
            'master_komponens',
            'master_sub_komponens',
            'master_akuns',
            'master_detils'
        ];
        
        foreach ($tables as $tableName) { // Ganti $table menjadi $tableName
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'deleted_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropSoftDeletes();
                });
                echo "Dropped deleted_at from {$tableName}\n";
            }
        }
    }
};