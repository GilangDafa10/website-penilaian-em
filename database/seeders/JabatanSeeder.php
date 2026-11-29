<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        // Sample organization for development only; preserve existing organization data.
        if (! app()->environment(['local', 'testing']) || Jabatan::exists()) {
            return;
        }

        foreach ([
            ['Kahim', null, null],
            ['Wakahim', null, null],
            ['Kabid', 'Contoh Bidang', null],
            ['Kadiv', 'Contoh Bidang', 'Contoh Divisi'],
            ['Staff', 'Contoh Bidang', 'Contoh Divisi'],
            ['Admin', null, null],
        ] as [$name, $bidang, $divisi]) {
            Jabatan::firstOrCreate([
                'nama_jabatan' => $name, 'bidang' => $bidang, 'divisi' => $divisi,
            ]);
        }
    }
}
