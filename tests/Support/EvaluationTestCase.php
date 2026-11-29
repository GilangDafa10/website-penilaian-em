<?php

namespace Tests\Support;

use App\Models\Jabatan;
use App\Models\Kriteria;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

abstract class EvaluationTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Use the complete production migration chain on an isolated in-memory DB.
        // This connection can never touch the application's configured database.
        config([
            'database.default' => 'evaluation_authorization',
            'database.connections.evaluation_authorization' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'foreign_key_constraints' => true,
            ],
            'session.driver' => 'array',
        ]);

        $this->artisan('migrate', ['--force' => true])->assertSuccessful();

        foreach (['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff', 'Admin', 'Unknown'] as $index => $role) {
            // Deliberately use IDs different from the old hard-coded role IDs.
            Role::create(['id' => $index + 11, 'nama_role' => $role]);
        }

        Kriteria::create(['nama_kriteria' => 'Kinerja', 'bobot' => '1']);
    }

    protected function tearDown(): void
    {
        DB::purge('evaluation_authorization');
        parent::tearDown();
    }

    protected function member(string $role, ?string $bidang = 'A', string $divisi = 'D1', bool $withJabatan = true): User
    {
        $jabatan = $withJabatan ? Jabatan::create([
            'nama_jabatan' => $role,
            'bidang' => $bidang,
            'divisi' => $divisi,
        ]) : null;

        $user = new User([
            'nim' => 'N'.(User::count() + 1),
            'nama' => $role.' '.(User::count() + 1),
            'password' => 'private-password-hash',
            'role_id' => Role::where('nama_role', $role)->value('id'),
            'id_jabatan' => $jabatan?->getKey(),
        ]);
        $user->save();

        return $user;
    }
}
