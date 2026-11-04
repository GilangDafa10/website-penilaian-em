<?php

namespace Tests\Support;

use App\Models\Jabatan;
use App\Models\Kriteria;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

abstract class EvaluationTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Isolate authorization tests from the existing broken migration chain.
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

        foreach ([
            '0001_01_01_000000_create_users_table.php',
            '2025_09_22_082613_create_jabatans_table.php',
            '2025_09_22_082735_create_kriterias_table.php',
            '2025_09_22_082826_create_penilaians_table.php',
            '2026_11_04_000001_add_unique_evaluation_scores.php',
        ] as $migration) {
            (require database_path('migrations/'.$migration))->up();
        }

        // Supply the runtime columns missing from the committed migrations.
        Schema::table('users', fn (Blueprint $table) => $table->unsignedBigInteger('id_jabatan')->nullable());
        Schema::table('jabatans', function (Blueprint $table) {
            $table->renameColumn('divisi_bidang', 'divisi');
            $table->string('bidang')->nullable();
        });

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
        $user->id_role = $user->role_id; // Legacy required column in the initial migration.
        $user->save();

        return $user;
    }
}
