<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Support\EvaluationEligibility;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\EvaluationTestCase;

class CreateUserModalTest extends EvaluationTestCase
{
    public function test_directory_provides_modal_choices_and_legacy_create_opens_the_modal(): void
    {
        $admin = $this->member('Admin');
        $this->actingAs($admin)->get('/usercontrol')->assertInertia(fn (Assert $page) => $page
            ->component('UserControl/Index')->where('openCreate', false)
            ->has('roles', 7)->has('jabatans', 1)
            ->where('jabatans.0.id_jabatan', $admin->id_jabatan));
        $this->get('/usercontrol/create')->assertRedirect(route('userControl.index', ['create' => 1]));
        $this->get('/usercontrol?create=1')->assertInertia(fn (Assert $page) => $page
            ->component('UserControl/Index')->where('openCreate', true));
    }

    public function test_creation_retains_applied_search_role_and_page_and_returns_success_toast(): void
    {
        $admin = $this->member('Admin');
        foreach (range(1, 24) as $number) {
            $this->member('Staff')->update(['nama' => 'Tim Modal '.$number]);
        }
        $role = Role::where('nama_role', 'Staff')->value('id');
        $context = ['search' => 'Tim Modal', 'role' => $role, 'page' => 2];
        $this->actingAs($admin)->post('/usercontrol', [
            'nama' => 'Tim Modal Baru', 'nim' => 'MODAL001', 'password' => 'modal-test-secret',
            'role_id' => $role, 'id_jabatan' => null, 'return_context' => $context,
        ])->assertRedirect(route('userControl.index', $context))
            ->assertSessionHas('toast_id')->assertSessionHas('success', 'Pengguna berhasil ditambahkan.');
        $created = User::where('nim', 'MODAL001')->firstOrFail();
        $this->assertTrue(Hash::check('modal-test-secret', $created->password));
        $this->assertNull($created->id_jabatan);

        $this->get(route('userControl.index', $context))->assertInertia(fn (Assert $page) => $page
            ->where('users.current_page', 2)->where('users.total', 25)
            ->where('filters.search', 'Tim Modal')->where('filters.role', (string) $role)
            ->where('openCreate', false)->where('flash.toast.message', 'Pengguna berhasil ditambahkan.'));
    }

    public function test_modal_validation_uses_its_error_bag_without_creating_a_partial_user(): void
    {
        $admin = $this->member('Admin');
        $target = $this->member('Staff');
        $this->actingAs($admin)->withHeader('X-Inertia-Error-Bag', 'createUser')
            ->from('/usercontrol?search=Staff')->post('/usercontrol', [
                'nama' => 'Anggota Belum Lengkap', 'nim' => $target->nim,
                'password' => '', 'role_id' => $target->role_id, 'id_jabatan' => null,
            ])->assertRedirect('/usercontrol?search=Staff')->assertSessionHasErrors(['nim', 'password']);
        $this->assertDatabaseCount('users', 2);
        $this->get('/usercontrol?search=Staff')->assertInertia(fn (Assert $page) => $page
            ->component('UserControl/Index')->has('errors.createUser.nim')->has('errors.createUser.password')
            ->missing('errors.nim')->where('flash.toast', null));
    }

    public function test_return_context_cannot_inject_redirect_addresses_or_unknown_fields(): void
    {
        $admin = $this->member('Admin');
        $this->actingAs($admin)->postJson('/usercontrol', [
            'nama' => 'Invalid Context', 'nim' => 'MODAL002', 'password' => 'modal-test-secret',
            'role_id' => Role::where('nama_role', 'Staff')->value('id'),
            'return_context' => ['url' => 'https://example.invalid', 'create' => 1],
        ])->assertUnprocessable()->assertJsonValidationErrors('return_context');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_members_cannot_get_create_choices_or_submit_members_through_the_modal(): void
    {
        $this->actingAs($this->member('Staff'))->get('/usercontrol?create=1')->assertForbidden();
        $this->get('/usercontrol/create')->assertForbidden();
        $this->post('/usercontrol', [])->assertForbidden();
    }

    public function test_edit_modal_retains_directory_context_password_assignment_and_evaluation_targets(): void
    {
        $admin = $this->member('Admin');
        $member = $this->member('Staff');
        $this->member('Kadiv');
        $this->member('Staff', 'B');
        $password = $member->password;
        $assignment = $member->id_jabatan;
        $eligibility = app(EvaluationEligibility::class);
        $targets = $eligibility->targetsFor($member)->pluck('id_user')->all();
        $context = ['search' => 'Diperbarui', 'role' => $member->role_id, 'page' => 2];

        $this->actingAs($admin)->put('/usercontrol/'.$member->getKey(), [
            'nama' => 'Anggota Diperbarui', 'nim' => $member->nim, 'password' => '',
            'role_id' => $member->role_id, 'id_jabatan' => $assignment, 'return_context' => $context,
        ])->assertRedirect(route('userControl.index', $context))
            ->assertSessionHas('success', 'Pengguna berhasil diperbarui.')->assertSessionHas('toast_id');

        $updated = $member->fresh();
        $this->assertSame('Anggota Diperbarui', $updated->nama);
        $this->assertSame($password, $updated->password);
        $this->assertSame($assignment, $updated->id_jabatan);
        $this->assertSame($targets, $eligibility->targetsFor($updated)->pluck('id_user')->all());
    }

    public function test_edit_modal_validation_stays_in_its_error_bag_and_rejects_invalid_return_context(): void
    {
        $admin = $this->member('Admin');
        $member = $this->member('Staff');
        $this->actingAs($admin)->withHeader('X-Inertia-Error-Bag', 'editUser')
            ->from('/usercontrol?search=Staff')->put('/usercontrol/'.$member->getKey(), [
                'nama' => '', 'nim' => $member->nim, 'password' => '',
                'role_id' => $member->role_id, 'id_jabatan' => $member->id_jabatan,
            ])->assertRedirect('/usercontrol?search=Staff')->assertSessionHasErrors('nama');
        $this->get('/usercontrol?search=Staff')->assertInertia(fn (Assert $page) => $page
            ->component('UserControl/Index')->has('errors.editUser.nama')->missing('errors.nama'));
        $this->putJson('/usercontrol/'.$member->getKey(), [
            'nama' => 'Tidak Disimpan', 'nim' => $member->nim, 'role_id' => $member->role_id,
            'return_context' => ['url' => 'https://example.invalid'],
        ])->assertUnprocessable()->assertJsonValidationErrors('return_context');
        $this->assertSame($member->nama, $member->fresh()->nama);
    }
}
