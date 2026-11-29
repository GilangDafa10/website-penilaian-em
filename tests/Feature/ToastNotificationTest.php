<?php

namespace Tests\Feature;

use App\Models\Kriteria;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\EvaluationTestCase;

class ToastNotificationTest extends EvaluationTestCase
{
    public function test_user_management_successes_share_distinct_toast_ids_and_existing_messages(): void
    {
        $admin = $this->member('Admin');
        $role = Role::where('nama_role', 'Staff')->value('id');
        $payload = ['nama' => 'Anggota Toast', 'nim' => 'TOAST001', 'password' => 'example-secret', 'role_id' => $role, 'id_jabatan' => null];
        $this->actingAs($admin)->post('/usercontrol', $payload)->assertRedirect('/usercontrol')
            ->assertSessionHas('toast_id', fn ($id) => Str::isUuid($id));
        $createdId = session('toast_id');
        $this->get('/usercontrol')->assertInertia(fn (Assert $page) => $page
            ->where('flash.toast', ['id' => $createdId, 'message' => 'Pengguna berhasil ditambahkan.', 'tone' => 'success'])
            ->where('flash.success', 'Pengguna berhasil ditambahkan.'));

        $target = User::where('nim', 'TOAST001')->firstOrFail();
        $this->put('/usercontrol/'.$target->id_user, [...$payload, 'nama' => 'Nama Diperbarui', 'password' => ''])
            ->assertRedirect('/usercontrol')->assertSessionHas('success', 'Pengguna berhasil diperbarui.');
        $updatedId = session('toast_id');
        $this->assertNotSame($createdId, $updatedId);
        $this->get('/usercontrol')->assertInertia(fn (Assert $page) => $page->where('flash.toast.id', $updatedId));

        $this->delete('/usercontrol/'.$target->id_user)->assertRedirect('/usercontrol')
            ->assertSessionHas('success', 'Pengguna berhasil dihapus.');
        $deletedId = session('toast_id');
        $this->assertNotSame($updatedId, $deletedId);
        $this->get('/usercontrol')->assertInertia(fn (Assert $page) => $page->where('flash.toast.id', $deletedId));
        $this->get('/usercontrol')->assertInertia(fn (Assert $page) => $page->where('flash.toast', null));
    }

    public function test_password_success_uses_toast_but_invalid_password_remains_a_form_error(): void
    {
        $member = $this->member('Staff');
        $member->update(['password' => Hash::make('old-secret')]);
        $this->actingAs($member)->from('/profil')->post('/profil', [
            'current_password' => 'wrong-password', 'new_password' => 'new-secret', 'new_password_confirmation' => 'new-secret',
        ])->assertSessionHasErrors('current_password')->assertSessionMissing('toast_id');
        $this->from('/profil')->post('/profil', [
            'current_password' => 'old-secret', 'new_password' => 'new-secret', 'new_password_confirmation' => 'new-secret',
        ])->assertRedirect('/profil')->assertSessionHas('toast_id', fn ($id) => Str::isUuid($id));
        $this->get('/profil')->assertInertia(fn (Assert $page) => $page
            ->where('flash.toast.message', 'Password berhasil diperbarui!')->where('flash.toast.tone', 'success'));
    }

    public function test_failed_user_action_does_not_generate_a_success_toast(): void
    {
        $admin = $this->member('Admin');
        $this->actingAs($admin)->from('/usercontrol')->delete('/usercontrol/'.$admin->id_user)
            ->assertSessionHasErrors('error')->assertSessionMissing('toast_id');
        $this->get('/usercontrol')->assertInertia(fn (Assert $page) => $page->where('flash.toast', null));
    }

    public function test_assessment_confirmation_keeps_its_existing_success_view_instead_of_a_toast(): void
    {
        $member = $this->member('Staff');
        $target = $this->member('Kadiv');
        $this->actingAs($member)->post('/penilaian', [
            'nim_dinilai' => $target->nim, 'nilai' => [Kriteria::first()->id_kriteria => 4],
        ])->assertRedirect('/penilaian')->assertSessionMissing('toast_id');
        $this->get('/penilaian')->assertInertia(fn (Assert $page) => $page
            ->where('flash.toast', null)->where('flash.evaluationSubmitted.nama', $target->nama)
            ->where('flash.success', 'Penilaian berhasil disimpan.'));
    }
}
