<?php

namespace Tests\Feature;

use App\Models\Jabatan;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Role;
use App\Models\User;
use App\Support\EvaluationEligibility;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EvaluationAuthorizationTest extends TestCase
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

    private function member(string $role, ?string $bidang = 'A', string $divisi = 'D1', bool $withJabatan = true): User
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

    public static function targetMatrix(): iterable
    {
        $roles = ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff', 'Admin', 'Unknown'];
        $expected = [
            'Kahim' => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv'],
            'Wakahim' => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv'],
            'Kabid' => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'],
            'Kadiv' => ['Kahim', 'Wakahim', 'Kabid', 'Staff'],
            'Staff' => ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'],
            'Admin' => [],
            'Unknown' => [],
        ];

        foreach ($roles as $evaluator) {
            foreach ($roles as $target) {
                yield "$evaluator -> $target" => [$evaluator, $target, in_array($target, $expected[$evaluator], true)];
            }
        }
    }

    #[DataProvider('targetMatrix')]
    public function test_target_matrix_is_enforced_on_lists_and_direct_requests(string $role, string $targetRole, bool $allowed): void
    {
        $evaluator = $this->member($role);
        $target = $this->member($targetRole);

        $this->assertSame($allowed, app(EvaluationEligibility::class)->targetsFor($evaluator)->whereKey($target->getKey())->exists());

        $this->actingAs($evaluator);
        $create = $this->get('/penilaian/create/'.$target->nim);
        $store = $this->post('/penilaian', ['nim_dinilai' => $target->nim, 'nilai' => [1 => 4]]);

        if ($allowed) {
            $create->assertOk();
            $store->assertRedirect(route('penilaian.index', $target->nim));
            $this->assertDatabaseHas('penilaians', ['id_penilai' => $evaluator->getKey(), 'id_dinilai' => $target->getKey(), 'skor' => 4]);
        } else {
            $create->assertForbidden();
            $store->assertForbidden();
            $this->assertDatabaseCount('penilaians', 0);
        }
    }

    public static function organizationalCases(): iterable
    {
        yield 'kabid same bidang other divisi' => ['Kabid', 'Staff', 'A', 'D2', true];
        yield 'kabid other bidang' => ['Kabid', 'Staff', 'B', 'D1', false];
        yield 'kadiv staff other divisi' => ['Kadiv', 'Staff', 'A', 'D2', false];
        yield 'kadiv duplicate divisi across bidang' => ['Kadiv', 'Staff', 'B', 'D1', false];
        yield 'kadiv kabid same bidang' => ['Kadiv', 'Kabid', 'A', 'D2', true];
        yield 'kadiv kabid other bidang' => ['Kadiv', 'Kabid', 'B', 'D1', false];
        yield 'staff same divisi' => ['Staff', 'Staff', 'A', 'D1', true];
        yield 'staff other divisi' => ['Staff', 'Staff', 'A', 'D2', false];
        yield 'staff duplicate divisi across bidang' => ['Staff', 'Kadiv', 'B', 'D1', false];
        yield 'staff kabid other bidang' => ['Staff', 'Kabid', 'B', 'D1', false];
        yield 'staff leader outside bidang' => ['Staff', 'Kahim', 'B', 'D2', true];
        yield 'kadiv leader outside bidang' => ['Kadiv', 'Wakahim', 'B', 'D2', true];
    }

    #[DataProvider('organizationalCases')]
    public function test_organizational_rules_match_the_visible_list(string $role, string $targetRole, string $bidang, string $divisi, bool $allowed): void
    {
        $evaluator = $this->member($role);
        $target = $this->member($targetRole, $bidang, $divisi);

        $this->actingAs($evaluator)->get('/penilaian')->assertInertia(fn (Assert $page) => $page
            ->component('Penilaian/Index')
            ->has('daftarTarget', $allowed ? 1 : 0));

        $create = $this->get('/penilaian/create/'.$target->nim);
        $store = $this->post('/penilaian', ['nim_dinilai' => $target->nim, 'nilai' => [1 => 5]]);

        if ($allowed) {
            $create->assertOk();
            $store->assertRedirect();
            $this->assertDatabaseCount('penilaians', 1);
        } else {
            $create->assertForbidden();
            $store->assertForbidden();
            $this->assertDatabaseCount('penilaians', 0);
        }
    }

    public function test_self_evaluation_is_denied_even_by_direct_post(): void
    {
        $user = $this->member('Staff');
        $this->actingAs($user)->get('/penilaian/create/'.$user->nim)->assertForbidden();
        $this->post('/penilaian', ['nim_dinilai' => $user->nim, 'nilai' => [1 => 5]])->assertForbidden();
        $this->assertDatabaseCount('penilaians', 0);
    }

    public function test_missing_assignments_do_not_grant_access(): void
    {
        foreach (['Kabid', 'Kadiv', 'Staff'] as $role) {
            foreach ([null, ''] as $bidang) {
                $user = $this->member($role, $bidang, '', withJabatan: $bidang !== null);
                $target = $this->member('Staff', $bidang, '');
                $this->assertFalse(app(EvaluationEligibility::class)->targetsFor($user)->exists());
                $this->actingAs($user)->get('/penilaian/create/'.$target->nim)->assertForbidden();
                $this->post('/penilaian', ['nim_dinilai' => $target->nim, 'nilai' => [1 => 4]])->assertForbidden();
            }
        }
        $this->assertDatabaseCount('penilaians', 0);
    }

    public static function nonAdminRoles(): iterable
    {
        foreach (['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff', 'Unknown'] as $role) {
            yield $role => [$role];
        }
    }

    #[DataProvider('nonAdminRoles')]
    public function test_non_admin_cannot_read_results_even_for_self_or_eligible_targets(string $role): void
    {
        $user = $this->member($role);
        $target = $this->member('Staff');
        $this->actingAs($user)->get('/hasilnilai')->assertForbidden();
        $this->get('/penilaian/'.$user->nim)->assertForbidden();
        $this->get('/penilaian/'.$target->nim)->assertForbidden();
    }

    public function test_admin_can_read_aggregate_results_and_legacy_detail_redirects(): void
    {
        $admin = $this->member('Admin');
        $target = $this->member('Staff');
        Penilaian::create(['id_penilai' => $this->member('Kadiv')->getKey(), 'id_dinilai' => $target->getKey(), 'id_kriteria' => 1, 'skor' => 4, 'tanggal_penilaian' => '2026-11-04']);

        $this->actingAs($admin)->get('/hasilnilai')->assertInertia(fn (Assert $page) => $page
            ->component('MainContent/HasilNilai')->has('data', 1)
            ->where('data.0.nama', $target->nama));
        $this->get('/penilaian/'.$target->nim)->assertRedirect(route('hasilnilai.index'));
    }

    public function test_guests_cannot_access_evaluation_endpoints(): void
    {
        $this->get('/penilaian')->assertRedirect(route('login'));
        $this->get('/penilaian/create/N1')->assertRedirect(route('login'));
        $this->post('/penilaian', ['nim_dinilai' => 'N1', 'nilai' => [1 => 4]])->assertRedirect(route('login'));
        $this->get('/penilaian/N1')->assertRedirect(route('login'));
        $this->get('/hasilnilai')->assertRedirect(route('login'));
    }

    public function test_password_is_not_serialized_in_inertia_props(): void
    {
        $user = $this->member('Staff');
        $target = $this->member('Kadiv');
        $this->actingAs($user)->get('/penilaian')->assertInertia(fn (Assert $page) => $page
            ->missing('auth.user.password')->missing('daftarTarget.0.password'));
        $this->get('/penilaian/create/'.$target->nim)->assertInertia(fn (Assert $page) => $page
            ->missing('auth.user.password')->missing('target.password'));
    }
}
