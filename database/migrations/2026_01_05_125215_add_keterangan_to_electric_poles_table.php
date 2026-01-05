<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('electric_poles', function (Blueprint $table) {
            $table->text('keterangan')->nullable()->after('alamat'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('electric_poles', function (Blueprint $table) {
            $table->dropColumn('keterangan');
        });
    }
};
