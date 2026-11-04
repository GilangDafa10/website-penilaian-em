<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('users')->select('nim')->groupBy('nim')->havingRaw('COUNT(*) > 1')->exists()) {
            throw new RuntimeException('Unique NIM belum dapat dipasang: ditemukan NIM duplikat. Tinjau data terlebih dahulu; migrasi ini tidak menghapus pengguna.');
        }

        if (! Schema::hasColumn('users', 'remember_token')) {
            Schema::table('users', fn (Blueprint $table) => $table->rememberToken());
        }

        if (! Schema::hasIndex('users', ['nim'], 'unique')) {
            Schema::table('users', fn (Blueprint $table) => $table->unique('nim', 'users_nim_unique'));
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('users', 'users_nim_unique')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropUnique('users_nim_unique'));
        }

        if (Schema::hasColumn('users', 'remember_token')) {
            Schema::table('users', fn (Blueprint $table) => $table->dropColumn('remember_token'));
        }
    }
};
