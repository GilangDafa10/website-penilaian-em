<?php

namespace Tests\Feature;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\Support\EvaluationTestCase;

class EvaluationSubmissionTest extends EvaluationTestCase
{
    private User $evaluator;

    private User $target;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([7, 12] as $id) {
            $criterion = new Kriteria(['nama_kriteria' => 'Kriteria '.$id, 'bobot' => '1']);
            $criterion->id_kriteria = $id;
            $criterion->save();
        }

        $this->evaluator = $this->member('Staff');
        $this->target = $this->member('Kadiv');
        $this->actingAs($this->evaluator);
    }

    private function payload(array $scores = [1 => 1, 7 => 5, 12 => 3]): array
    {
        return ['nim_dinilai' => $this->target->nim, 'nilai' => $scores];
    }

    private function existingScore(array $overrides = []): Penilaian
    {
        return Penilaian::create(array_replace([
            'id_penilai' => $this->evaluator->getKey(),
            'id_dinilai' => $this->target->getKey(),
            'id_kriteria' => 1,
            'skor' => 2,
            'tanggal_penilaian' => '2026-11-04',
        ], $overrides));
    }

    public function test_complete_submission_saves_every_criterion_and_reports_success(): void
    {
        $this->post('/penilaian', $this->payload([12 => 3, 1 => 1, 7 => '5']))
            ->assertRedirect(route('penilaian.index'))
            ->assertSessionHas('success', 'Penilaian berhasil disimpan.');

        $this->assertDatabaseCount('penilaians', 3);
        $this->assertSame([1 => 1, 7 => 5, 12 => 3], Penilaian::orderBy('id_kriteria')->pluck('skor', 'id_kriteria')->all());
        $this->assertSame(1, Penilaian::distinct()->count('tanggal_penilaian'));
    }

    public static function invalidScores(): iterable
    {
        yield 'missing one criterion' => [[1 => 2, 7 => 3], 'nilai'];
        yield 'unknown id replaces required id' => [[1 => 2, 7 => 3, 999 => 4], 'nilai'];
        yield 'extra unknown id' => [[1 => 2, 7 => 3, 12 => 4, 999 => 5], 'nilai'];
        yield 'non canonical id' => [['01' => 2, 7 => 3, 12 => 4], 'nilai'];
        yield 'named key' => [['kinerja' => 2, 7 => 3, 12 => 4], 'nilai'];
        yield 'below minimum' => [[1 => 0, 7 => 3, 12 => 4], 'nilai.1'];
        yield 'above maximum' => [[1 => 6, 7 => 3, 12 => 4], 'nilai.1'];
        yield 'fractional number' => [[1 => 2.5, 7 => 3, 12 => 4], 'nilai.1'];
        yield 'text score' => [[1 => 'baik', 7 => 3, 12 => 4], 'nilai.1'];
        yield 'null score' => [[1 => null, 7 => 3, 12 => 4], 'nilai.1'];
        yield 'nested score' => [[1 => ['skor' => 4], 7 => 3, 12 => 4], 'nilai.1'];
        yield 'boolean score' => [[1 => true, 7 => 3, 12 => 4], 'nilai.1'];
        yield 'empty scores' => [[], 'nilai'];
    }

    #[DataProvider('invalidScores')]
    public function test_invalid_or_incomplete_scores_never_write_rows(array $scores, string $error): void
    {
        $this->postJson('/penilaian', $this->payload($scores))
            ->assertUnprocessable()->assertJsonValidationErrors($error);
        $this->assertDatabaseCount('penilaians', 0);
    }

    public function test_non_array_or_missing_scores_are_rejected(): void
    {
        foreach ([null, '4', 4, true] as $scores) {
            $this->postJson('/penilaian', ['nim_dinilai' => $this->target->nim, 'nilai' => $scores])
                ->assertUnprocessable()->assertJsonValidationErrors('nilai');
        }

        $this->postJson('/penilaian', ['nim_dinilai' => $this->target->nim])
            ->assertUnprocessable()->assertJsonValidationErrors('nilai');
        $this->assertDatabaseCount('penilaians', 0);
    }

    public function test_unknown_target_is_rejected_before_writing_scores(): void
    {
        $this->postJson('/penilaian', array_replace($this->payload(), ['nim_dinilai' => 'UNKNOWN']))
            ->assertUnprocessable()->assertJsonValidationErrors('nim_dinilai');
        $this->assertDatabaseCount('penilaians', 0);
    }

    public function test_second_submission_does_not_overwrite_or_add_scores(): void
    {
        $this->post('/penilaian', $this->payload())->assertRedirect(route('penilaian.index'));
        $this->postJson('/penilaian', $this->payload([1 => 5, 7 => 1, 12 => 2]))
            ->assertUnprocessable()->assertJsonValidationErrors('error');

        $this->assertDatabaseCount('penilaians', 3);
        $this->assertSame([1 => 1, 7 => 5, 12 => 3], Penilaian::orderBy('id_kriteria')->pluck('skor', 'id_kriteria')->all());
    }

    public function test_legacy_partial_submission_is_not_silently_replaced(): void
    {
        $this->existingScore();
        $this->postJson('/penilaian', $this->payload())
            ->assertUnprocessable()->assertJsonValidationErrors('error');
        $this->assertDatabaseCount('penilaians', 1);
        $this->assertDatabaseHas('penilaians', ['id_kriteria' => 1, 'skor' => 2]);
    }

    public function test_database_failure_on_second_score_rolls_back_first_score_and_allows_retry(): void
    {
        $unrelated = $this->existingScore(['id_penilai' => $this->member('Staff')->getKey()]);

        DB::unprepared("CREATE TRIGGER fail_second_score BEFORE INSERT ON penilaians
            WHEN NEW.id_kriteria = 7 BEGIN SELECT RAISE(ABORT, 'Simulated storage failure'); END");

        $this->withoutExceptionHandling();
        try {
            $this->post('/penilaian', $this->payload());
            $this->fail('The second insert should fail.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('Simulated storage failure', $exception->getMessage());
        }

        $this->assertSame(0, Penilaian::where('id_penilai', $this->evaluator->getKey())->count());
        $this->assertDatabaseCount('penilaians', 1);
        $this->assertDatabaseHas('penilaians', ['id_penilaian' => $unrelated->getKey(), 'skor' => 2]);
        $this->assertSame(0, DB::transactionLevel());

        DB::unprepared('DROP TRIGGER fail_second_score');
        $this->post('/penilaian', $this->payload())->assertRedirect(route('penilaian.index'));
        $this->assertDatabaseCount('penilaians', 4);
    }

    public function test_database_constraint_rejects_duplicate_rows_outside_the_submission_action(): void
    {
        $this->existingScore();
        try {
            $this->existingScore(['skor' => 5]);
            $this->fail('The unique constraint should reject this duplicate.');
        } catch (UniqueConstraintViolationException) {
            $this->assertDatabaseCount('penilaians', 1);
            $this->assertDatabaseHas('penilaians', ['skor' => 2]);
        }
    }

    public function test_different_evaluators_and_targets_can_have_independent_submissions(): void
    {
        $this->post('/penilaian', $this->payload())->assertRedirect();
        $this->actingAs($this->member('Staff'))->post('/penilaian', $this->payload())->assertRedirect();

        $this->actingAs($this->evaluator)->post('/penilaian', array_replace($this->payload(), [
            'nim_dinilai' => $this->member('Kadiv')->nim,
        ]))->assertRedirect();

        $this->assertDatabaseCount('penilaians', 9);
    }

    public function test_changed_criteria_require_a_fresh_complete_form(): void
    {
        $newCriterion = Kriteria::create(['nama_kriteria' => 'Baru', 'bobot' => '1']);
        $this->postJson('/penilaian', $this->payload())->assertUnprocessable()->assertJsonValidationErrors('nilai');
        $this->assertDatabaseCount('penilaians', 0);

        $this->post('/penilaian', $this->payload([1 => 1, 7 => 5, 12 => 3, $newCriterion->getKey() => 4]))->assertRedirect();
        $this->assertDatabaseCount('penilaians', 4);
    }

    public function test_no_criteria_cannot_produce_a_successful_submission(): void
    {
        Kriteria::query()->delete();
        $this->postJson('/penilaian', $this->payload())->assertUnprocessable()
            ->assertJsonValidationErrors('nilai')
            ->assertJsonPath('errors.nilai.0', 'Kriteria penilaian belum tersedia. Hubungi Admin.');
        $this->assertDatabaseCount('penilaians', 0);
    }

    public function test_migration_refuses_existing_duplicates_without_removing_them(): void
    {
        $migration = require database_path('migrations/2026_11_04_000001_add_unique_evaluation_scores.php');
        $migration->down();
        $this->existingScore();
        $this->existingScore(['skor' => 5]);

        try {
            $migration->up();
            $this->fail('Existing duplicates must block the migration.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('ditemukan duplikasi', $exception->getMessage());
        }

        $this->assertDatabaseCount('penilaians', 2);
        $this->assertSame([2, 5], Penilaian::orderBy('id_penilaian')->pluck('skor')->all());
    }

    public function test_migration_can_be_rolled_back_and_reapplied_without_data_loss(): void
    {
        $migration = require database_path('migrations/2026_11_04_000001_add_unique_evaluation_scores.php');
        $this->existingScore();
        $migration->down();
        $this->assertDatabaseCount('penilaians', 1);
        $migration->up();

        $this->expectException(UniqueConstraintViolationException::class);
        $this->existingScore(['skor' => 5]);
    }
}
