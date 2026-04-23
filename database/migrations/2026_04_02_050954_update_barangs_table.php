<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->string('kategori')->nullable()->after('id');
            $table->string('merk')->nullable()->after('kategori');
            $table->string('type')->nullable()->after('merk');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('kategori');
            $table->dropColumn('merk');
            $table->dropColumn('type');
        });
    }
};