<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasDuplicates = DB::table('penilaians')
            ->select('id_penilai', 'id_dinilai', 'id_kriteria')
            ->groupBy('id_penilai', 'id_dinilai', 'id_kriteria')
            ->havingRaw('COUNT(*) > 1')->exists();

        if ($hasDuplicates) {
            throw new RuntimeException(
                'Unique constraint penilaian belum dapat dipasang: ditemukan duplikasi penilai, target, dan kriteria. Tinjau data duplikat terlebih dahulu; migrasi ini tidak menghapus data.'
            );
        }

        Schema::table('penilaians', function (Blueprint $table) {
            $table->unique(
                ['id_penilai', 'id_dinilai', 'id_kriteria'],
                'penilaians_penilai_dinilai_kriteria_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropUnique('penilaians_penilai_dinilai_kriteria_unique');
        });
    }
};
