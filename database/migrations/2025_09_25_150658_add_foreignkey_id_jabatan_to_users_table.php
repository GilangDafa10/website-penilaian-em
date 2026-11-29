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
        if (! Schema::hasColumn('users', 'id_jabatan')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('id_jabatan')->nullable();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('id_jabatan')
                ->references('id_jabatan')
                ->on('jabatans')
                ->nullOnDelete()
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_jabatan']);
        });
    }
};
