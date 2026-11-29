<?php

namespace Tests\Feature;

use App\Models\Jabatan;
use App\Models\Kriteria;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Tests\TestCase;

class DatabaseSetupTest extends TestCase
{
    private array $seedEnvironment = [];

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'migration_checks',
            'database.connections.migration_checks' => [
                'driver' => 'sqlite', 'database' => ':memory:', 'foreign_key_constraints' => true,
            ],
            'session.driver' => 'array',
        ]);

        foreach (['SEED_ADMIN_NIM', 'SEED_ADMIN_NAME', 'SEED_ADMIN_PASSWORD'] as $name) {
            $this->seedEnvironment[$name] = [getenv($name), $_ENV[$name] ?? null, $_SERVER[$name] ?? null];
            $this->setSeedEnvironment($name, '');
        }

        $this->artisan('migrate', ['--force' => true])->assertSuccessful();
    }

    protected function tearDown(): void
    {
        foreach ($this->seedEnvironment as $name => [$original, $env, $server]) {
            $original === false ? putenv($name) : putenv($name.'='.$original);
            if ($env === null) {
                unset($_ENV[$name]);
            } else {
                $_ENV[$name] = $env;
            }
            if ($server === null) {
                unset($_SERVER[$name]);
            } else {
                $_SERVER[$name] = $server;
            }
        }
        DB::purge('migration_checks');
        parent::tearDown();
    }

    private function setSeedEnvironment(string $name, string $value): void
    {
        putenv($name.'='.$value);
        $_ENV[$name] = $_SERVER[$name] = $value;
    }

    public function test_complete_migration_chain_creates_runtime_schema(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['id_user', 'nim', 'nama', 'password', 'role_id', 'id_jabatan', 'remember_token']));
        $this->assertFalse(Schema::hasColumn('users', 'id_role'));
        $this->assertTrue(Schema::hasColumns('jabatans', ['bidang', 'divisi']));
        $this->assertFalse(Schema::hasColumn('jabatans', 'divisi_bidang'));
        $this->assertTrue(Schema::hasIndex('users', ['nim'], 'unique'));
        $this->assertTrue(Schema::hasIndex('penilaians', ['id_penilai', 'id_dinilai', 'id_kriteria'], 'unique'));
        $this->assertTrue(Schema::hasTable('sessions'));
    }

    public function test_full_migration_chain_can_roll_back_and_run_again(): void
    {
        $this->artisan('migrate:reset', ['--force' => true])->assertSuccessful();
        $this->assertFalse(Schema::hasTable('users'));
        $this->assertFalse(Schema::hasTable('jabatans'));
        $this->assertFalse(Schema::hasTable('penilaians'));
        $this->artisan('migrate', ['--force' => true])->assertSuccessful();
        $this->assertTrue(Schema::hasColumn('users', 'remember_token'));
    }

    public function test_default_seeding_is_idempotent_and_does_not_create_shared_credentials(): void
    {
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $this->assertDatabaseCount('roles', 6);
        $this->assertDatabaseCount('jabatans', 6);
        $this->assertDatabaseCount('kriterias', 3);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_production_seeding_does_not_install_a_demo_organization_or_rubric(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $this->assertDatabaseCount('roles', 6);
        $this->assertDatabaseCount('jabatans', 0);
        $this->assertDatabaseCount('kriterias', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_seeding_preserves_existing_organization_and_rubric(): void
    {
        Jabatan::create(['nama_jabatan' => 'Staff', 'bidang' => 'Bidang asli', 'divisi' => 'Divisi asli']);
        Kriteria::create(['nama_kriteria' => 'Rubrik asli', 'bobot' => '20']);
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $this->assertDatabaseCount('jabatans', 1);
        $this->assertDatabaseCount('kriterias', 1);
        $this->assertDatabaseHas('kriterias', ['nama_kriteria' => 'Rubrik asli', 'bobot' => '20']);
    }

    public function test_admin_bootstrap_uses_explicit_credentials_and_never_resets_existing_password(): void
    {
        $this->setSeedEnvironment('SEED_ADMIN_NIM', 'ADMIN001');
        $this->setSeedEnvironment('SEED_ADMIN_NAME', 'Admin awal');
        $this->setSeedEnvironment('SEED_ADMIN_PASSWORD', 'Test-seed-password-2026!');
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $user = User::where('nim', 'ADMIN001')->firstOrFail();
        $this->assertSame('Admin', $user->role->nama_role);
        $this->assertTrue(Hash::check('Test-seed-password-2026!', $user->password));
        $originalPassword = $user->password;

        $this->setSeedEnvironment('SEED_ADMIN_PASSWORD', 'New-test-password-2026!');
        $this->setSeedEnvironment('SEED_ADMIN_NAME', 'Nama lain');
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $this->assertSame($originalPassword, $user->fresh()->password);
        $this->assertSame('Admin awal', $user->fresh()->nama);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_factory_uses_real_columns_and_valid_relationships(): void
    {
        $users = User::factory()->count(3)->create();
        $this->assertDatabaseCount('users', 3);
        $this->assertSame(3, $users->pluck('nim')->unique()->count());
        foreach ($users as $user) {
            $this->assertSame('Staff', $user->role->nama_role);
            $this->assertNotNull($user->jabatan);
            $this->assertNotSame('password', $user->password);
        }
    }

    public function test_weak_admin_bootstrap_password_is_rejected(): void
    {
        $this->setSeedEnvironment('SEED_ADMIN_NIM', 'ADMIN001');
        $this->setSeedEnvironment('SEED_ADMIN_PASSWORD', '123456');

        try {
            (new UserSeeder)->run();
            $this->fail('A weak bootstrap password must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('password', $exception->errors());
        }
        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_bootstrap_never_promotes_an_existing_non_admin(): void
    {
        $user = User::factory()->create(['nim' => 'ADMIN001']);
        $this->setSeedEnvironment('SEED_ADMIN_NIM', 'ADMIN001');
        $this->setSeedEnvironment('SEED_ADMIN_PASSWORD', 'Test-seed-password-2026!');

        try {
            (new UserSeeder)->run();
            $this->fail('An existing non-Admin must not be promoted by seeding.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('non-Admin', $exception->getMessage());
        }
        $this->assertSame('Staff', $user->fresh()->role->nama_role);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_unique_nim_is_enforced_by_database(): void
    {
        User::factory()->create(['nim' => 'DUPLICATE']);
        $this->expectException(UniqueConstraintViolationException::class);
        User::factory()->create(['nim' => 'DUPLICATE']);
    }

    public function test_duplicate_nim_blocks_new_constraint_without_deleting_accounts(): void
    {
        $migration = require database_path('migrations/2026_11_04_000002_harden_user_identity.php');
        $migration->down();
        $role = Role::create(['id' => 1, 'nama_role' => 'Staff']);
        foreach (['Satu', 'Dua'] as $name) {
            User::create(['nim' => 'DUP', 'nama' => $name, 'password' => 'test-hash', 'role_id' => $role->getKey()]);
        }

        try {
            $migration->up();
            $this->fail('Duplicate NIM must prevent the migration.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('NIM duplikat', $exception->getMessage());
        }
        $this->assertDatabaseCount('users', 2);
        $this->assertFalse(Schema::hasColumn('users', 'remember_token'));
    }

    public function test_removing_jabatan_preserves_its_users(): void
    {
        $user = User::factory()->create();
        $user->jabatan->delete();
        $this->assertNotNull($user->fresh());
        $this->assertNull($user->fresh()->id_jabatan);
    }
}
