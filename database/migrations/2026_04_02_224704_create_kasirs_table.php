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
        Schema::create('kasirs', function (Blueprint $table) {
            $table->id();
            $table->integer('uang_2000')->default(0);
            $table->integer('uang_5000')->default(0);
            $table->integer('uang_10000')->default(0);
            $table->integer('uang_20000')->default(0);
            $table->integer('uang_50000')->default(0);
            $table->integer('uang_100000')->default(0);

            $table->bigInteger('atm')->default(0);
            $table->bigInteger('dihutang')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasirs');
    }
};
