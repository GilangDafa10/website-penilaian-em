<?php

namespace Tests\Feature;

use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\EvaluationTestCase;

class EvaluationReportTest extends EvaluationTestCase
{
    public function test_report_preserves_rounding_and_unweighted_formula_without_name_collisions(): void
    {
        $first = Kriteria::first();
        $first->update(['nama_kriteria' => 'nama', 'bobot' => '100']);
        $second = Kriteria::create(['nama_kriteria' => 'nama', 'bobot' => '1']);
        Kriteria::create(['nama_kriteria' => 'Belum dinilai', 'bobot' => '1']);
        $target = $this->member('Kadiv');

        foreach ([2, 2, 3] as $index => $score) {
            $evaluator = $this->member('Staff');
            Penilaian::create(['id_penilai' => $evaluator->getKey(), 'id_dinilai' => $target->getKey(),
                'id_kriteria' => $first->getKey(), 'skor' => $score, 'tanggal_penilaian' => '2026-11-01']);
            Penilaian::create(['id_penilai' => $evaluator->getKey(), 'id_dinilai' => $target->getKey(),
                'id_kriteria' => $second->getKey(), 'skor' => 4, 'tanggal_penilaian' => '2026-11-04']);
        }

        $this->actingAs($this->member('Admin'))->get('/hasilnilai')->assertInertia(fn (Assert $page) => $page
            ->component('MainContent/HasilNilai')->has('data', 1)
            ->where('data.0.nama', $target->nama)->where('data.0.tanggal', '2026-11-04')
            ->where('data.0.nilai.1', 2.33)->where('data.0.nilai.2', 4)
            ->where('data.0.nilai.3', '-')->where('data.0.rata_rata_semua_kriteria', 3.17));
    }

    public function test_report_uses_one_aggregate_query_for_many_targets_and_criteria(): void
    {
        $criterion = Kriteria::first();
        $evaluator = $this->member('Staff');
        foreach (range(1, 15) as $index) {
            Penilaian::create(['id_penilai' => $evaluator->getKey(), 'id_dinilai' => $this->member('Kadiv')->getKey(),
                'id_kriteria' => $criterion->getKey(), 'skor' => 4, 'tanggal_penilaian' => '2026-11-04']);
        }

        $admin = $this->member('Admin');
        $aggregateCount = 0;
        DB::listen(function ($query) use (&$aggregateCount) {
            if (str_contains(strtolower($query->sql), 'avg(')) {
                $aggregateCount++;
            }
        });
        $this->actingAs($admin)->get('/hasilnilai')->assertInertia(fn (Assert $page) => $page->has('data', 15));
        $this->assertSame(1, $aggregateCount);
    }

    public function test_empty_report_is_successful_and_contains_no_invented_rows(): void
    {
        $this->actingAs($this->member('Admin'))->get('/hasilnilai')
            ->assertInertia(fn (Assert $page) => $page->has('data', 0));
    }
}
