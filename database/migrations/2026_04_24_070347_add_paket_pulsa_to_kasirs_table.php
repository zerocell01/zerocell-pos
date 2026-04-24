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
        Schema::table('kasirs', function (Blueprint $table) {
            $table->bigInteger('uang_paket_data')->default(0)->after('atm');
            $table->bigInteger('uang_pulsa')->default(0)->after('uang_paket_data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kasirs', function (Blueprint $table) {
            $table->dropColumn('uang_paket_data');
            $table->dropColumn('uang_pulsa');
        });
    }
};
