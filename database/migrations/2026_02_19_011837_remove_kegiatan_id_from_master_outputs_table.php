<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('master_komponens', function (Blueprint $table) {
            if (Schema::hasColumn('master_komponens', 'sub_output_id')) {
                $table->dropForeign(['sub_output_id']);
                $table->dropColumn('sub_output_id');
            }
        });
    }

    public function down()
    {
        Schema::table('master_komponens', function (Blueprint $table) {
            $table->unsignedBigInteger('sub_output_id')->nullable();
            $table->foreign('sub_output_id')->references('id')->on('master_sub_outputs');
        });
    }
};