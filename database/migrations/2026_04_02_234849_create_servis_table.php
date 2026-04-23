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
    Schema::create('servis', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->date('tanggal_masuk');
        $table->string('type_hp');
        $table->string('kelengkapan')->nullable();
        $table->text('kerusakan');
        $table->bigInteger('modal')->default(0);
        $table->bigInteger('harga')->default(0);
        $table->bigInteger('keuntungan')->default(0);
        $table->string('garansi')->nullable();
        $table->string('status')->default('Proses');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
