<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\EvaluationTestCase;

class UserManagementTest extends EvaluationTestCase
{
    public function test_admin_without_assignment_is_visible_and_can_be_edited(): void
    {
        $admin = $this->member('Admin', withJabatan: false);
        $this->actingAs($admin)->get('/usercontrol')->assertInertia(fn (Assert $page) => $page
            ->has('users.data', 1)->where('users.data.0.id_user', $admin->getKey())->missing('users.data.0.password'));
        $this->get('/usercontrol/'.$admin->getKey().'/edit')->assertInertia(fn (Assert $page) => $page
            ->where('user.id_jabatan', null)->missing('user.password'));
    }

    public function test_user_can_be_created_without_assignment_and_password_is_hashed(): void
    {
        $this->actingAs($this->member('Admin'))->post('/usercontrol', [
            'nama' => 'Anggota Baru', 'nim' => 'NEW001', 'password' => 'example-secret',
            'role_id' => Role::where('nama_role', 'Staff')->value('id'), 'id_jabatan' => null,
        ])->assertRedirect(route('userControl.index'));
        $created = User::where('nim', 'NEW001')->firstOrFail();
        $this->assertNull($created->id_jabatan);
        $this->assertTrue(Hash::check('example-secret', $created->password));
    }

    public function test_empty_password_keeps_existing_password_and_assignment(): void
    {
        $admin = $this->member('Admin');
        $user = $this->member('Staff');
        $password = $user->password;
        $this->actingAs($admin)->put('/usercontrol/'.$user->getKey(), [
            'nama' => 'Nama Diperbarui', 'nim' => $user->nim, 'password' => '',
            'role_id' => $user->role_id, 'id_jabatan' => $user->id_jabatan,
        ])->assertRedirect(route('userControl.index'));
        $this->assertSame($password, $user->fresh()->password);
        $this->get('/usercontrol/'.$user->getKey().'/edit')->assertInertia(fn (Assert $page) => $page
            ->where('user.jabatan.id_jabatan', $user->id_jabatan));
    }

    public function test_self_delete_and_last_admin_demotion_are_rejected(): void
    {
        $admin = $this->member('Admin');
        $this->actingAs($admin)->deleteJson('/usercontrol/'.$admin->getKey())
            ->assertUnprocessable()->assertJsonValidationErrors('error');
        $this->putJson('/usercontrol/'.$admin->getKey(), [
            'nama' => $admin->nama, 'nim' => $admin->nim,
            'role_id' => Role::where('nama_role', 'Staff')->value('id'),
        ])->assertUnprocessable()->assertJsonValidationErrors('error');
        $this->assertSame('Admin', $admin->fresh()->role->nama_role);
    }

    public function test_admin_can_remove_another_admin_when_one_remains(): void
    {
        $admin = $this->member('Admin');
        $other = $this->member('Admin');
        $this->actingAs($admin)->delete('/usercontrol/'.$other->getKey())->assertRedirect(route('userControl.index'));
        $this->assertDatabaseMissing('users', ['id_user' => $other->getKey()]);
        $this->assertDatabaseHas('users', ['id_user' => $admin->getKey()]);
    }

    public function test_field_limits_and_unknown_assignment_return_validation_errors(): void
    {
        $this->actingAs($this->member('Admin'))->postJson('/usercontrol', [
            'nama' => str_repeat('x', 101), 'nim' => str_repeat('1', 21), 'password' => 'example-secret',
            'role_id' => Role::where('nama_role', 'Staff')->value('id'), 'id_jabatan' => 999999,
        ])->assertUnprocessable()->assertJsonValidationErrors(['nama', 'nim', 'id_jabatan']);
        $this->assertDatabaseCount('users', 1);
    }
}
