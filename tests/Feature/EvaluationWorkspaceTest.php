<?php

namespace Tests\Feature;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Role;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\EvaluationTestCase;

class EvaluationWorkspaceTest extends EvaluationTestCase
{
    public function test_member_dashboard_counts_only_eligible_targets_and_own_submissions(): void
    {
        $member = $this->member('Staff');
        $done = $this->member('Kadiv');
        $pending = $this->member('Staff');
        $outsider = $this->member('Staff', 'Other', 'Other');
        $otherEvaluator = $this->member('Staff', 'Other', 'Other');
        $this->rate($member, $done);
        $this->rate($otherEvaluator, $pending);
        $this->rate($member, $outsider);

        $this->actingAs($member)->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->component('MainContent/Dashboard')
            ->where('evaluation', ['total' => 2, 'completed' => 1, 'remaining' => 1])
            ->has('targets', 2)->missing('reportPreview')->missing('overview')
            ->where('targets', fn ($targets) => collect($targets)->where('id_user', $done->id_user)->first()['sudah_dinilai'] === true
                && collect($targets)->where('id_user', $pending->id_user)->first()['sudah_dinilai'] === false));
    }

    public function test_empty_member_dashboard_has_no_invented_progress(): void
    {
        $this->actingAs($this->member('Staff', withJabatan: false))->get('/dashboard')
            ->assertInertia(fn (Assert $page) => $page->has('targets', 0)
                ->where('evaluation', ['total' => 0, 'completed' => 0, 'remaining' => 0]));
    }

    public function test_admin_dashboard_uses_distinct_people_and_report_metadata(): void
    {
        $admin = $this->member('Admin');
        $rater = $this->member('Staff');
        $target = $this->member('Kadiv');
        $this->member('Staff', withJabatan: false);
        $this->rate($rater, $target);
        $second = Kriteria::create(['nama_kriteria' => 'Komunikasi', 'bobot' => '1']);
        $this->rate($rater, $target, $second->id_kriteria);

        $this->actingAs($admin)->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('overview', ['members' => 3, 'assessed' => 1, 'raters' => 1, 'criteria' => 2, 'unassigned' => 1])
            ->has('reportPreview', 1)->where('reportPreview.0.jumlah_penilai', 1)
            ->where('reportPreview.0.nim', $target->nim)->where('reportPreview.0.role', 'Kadiv')
            ->missing('targets'));
    }

    public function test_directory_filters_search_all_records_and_preserve_pagination_query(): void
    {
        $admin = $this->member('Admin');
        foreach (range(1, 24) as $number) {
            $this->member('Staff')->update(['nama' => 'Tim Anggota '.$number]);
        }
        $this->member('Kadiv')->update(['nama' => 'Tim Anggota Kadiv']);
        $role = Role::where('nama_role', 'Staff')->value('id');
        $this->actingAs($admin)->get('/usercontrol?search=Tim&role='.$role)
            ->assertInertia(fn (Assert $page) => $page->where('users.total', 24)->has('users.data', 20)
                ->where('users.next_page_url', fn ($url) => str_contains($url, 'search=Tim') && str_contains($url, 'role='.$role)));
        $this->get('/usercontrol?search=Anggota%2024&role='.$role)
            ->assertInertia(fn (Assert $page) => $page->where('users.total', 1)->where('users.data.0.nama', 'Tim Anggota 24'));
    }

    public function test_admin_can_open_own_profile_and_guide_without_becoming_an_evaluator(): void
    {
        $admin = $this->member('Admin');
        $this->actingAs($admin)->get('/profil')->assertInertia(fn (Assert $page) => $page->where('user.id_user', $admin->id_user));
        $this->get('/panduan')->assertInertia(fn (Assert $page) => $page->component('MainContent/Panduan'));
        $this->get('/penilaian')->assertForbidden();
    }

    public function test_submission_returns_target_confirmation_without_exposing_results(): void
    {
        $member = $this->member('Staff');
        $target = $this->member('Kadiv');
        $this->actingAs($member)->post('/penilaian', ['nim_dinilai' => $target->nim, 'nilai' => [Kriteria::first()->id_kriteria => 4]])
            ->assertRedirect('/penilaian')->assertSessionHas('evaluation_submitted.nama', $target->nama);
        $this->get('/penilaian')->assertInertia(fn (Assert $page) => $page->where('flash.evaluationSubmitted.nama', $target->nama)->missing('data'));
    }

    private function rate($rater, $target, int $criterion = 1): void
    {
        Penilaian::create(['id_penilai' => $rater->id_user, 'id_dinilai' => $target->id_user,
            'id_kriteria' => $criterion, 'skor' => 4, 'tanggal_penilaian' => '2026-11-04']);
    }
}
