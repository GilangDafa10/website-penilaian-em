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
        Schema::table('jabatans', function (Blueprint $table) {
            $table->renameColumn('divisi_bidang', 'divisi');
        });

        Schema::table('jabatans', function (Blueprint $table) {
            $table->string('divisi', 50)->nullable()->change();
            $table->string('bidang', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jabatans', function (Blueprint $table) {
            $table->renameColumn('divisi', 'divisi_bidang');
            $table->dropColumn('bidang');
        });
    }
};
