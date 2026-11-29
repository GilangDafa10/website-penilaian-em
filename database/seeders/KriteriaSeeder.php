<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        // The actual rubric is organization-owned. Never append demo criteria to it.
        if (! app()->environment(['local', 'testing']) || Kriteria::exists()) {
            return;
        }

        foreach (['Contoh: Kedisiplinan', 'Contoh: Tanggung Jawab', 'Contoh: Kerja Sama'] as $name) {
            Kriteria::firstOrCreate(['nama_kriteria' => $name], ['bobot' => '1']);
        }
    }
}
