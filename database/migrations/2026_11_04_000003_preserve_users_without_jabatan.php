<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (Schema::getForeignKeys('users') as $foreignKey) {
            if ($foreignKey['columns'] === ['id_jabatan']) {
                $foreign = DB::getDriverName() === 'sqlite' ? ['id_jabatan'] : $foreignKey['name'];
                Schema::table('users', fn (Blueprint $table) => $table->dropForeign($foreign));
            }
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'id_jabatan')) {
                $table->unsignedBigInteger('id_jabatan')->nullable()->change();
            } else {
                $table->unsignedBigInteger('id_jabatan')->nullable();
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('id_jabatan')->references('id_jabatan')->on('jabatans')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_jabatan']);
            $table->foreign('id_jabatan')->references('id_jabatan')->on('jabatans')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });
    }
};
