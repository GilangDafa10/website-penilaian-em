<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff', 'Admin'] as $name) {
            Role::firstOrCreate(['nama_role' => $name], ['id' => ((int) Role::max('id')) + 1]);
        }
    }
}
