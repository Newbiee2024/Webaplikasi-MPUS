<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Cek foreign key constraints
        $foreignKeys = DB::select("
            SELECT 
                CONSTRAINT_NAME,
                TABLE_NAME,
                COLUMN_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE TABLE_NAME = 'master_akuns' 
            AND CONSTRAINT_NAME LIKE '%foreign%'
        ");
        
        echo "Foreign keys pada tabel master_akuns:\n";
        foreach ($foreignKeys as $fk) {
            echo "Nama: {$fk->CONSTRAINT_NAME}\n";
            echo "Kolom: {$fk->COLUMN_NAME}\n";
            echo "Tabel referensi: {$fk->REFERENCED_TABLE_NAME}\n\n";
        }
    }

    public function down()
    {
        //
    }
};