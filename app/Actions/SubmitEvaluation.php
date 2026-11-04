<?php

namespace App\Actions;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Support\EvaluationEligibility;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SubmitEvaluation
{
    public function __construct(private EvaluationEligibility $eligibility) {}

    public function submit(User $evaluator, User $target, array $scores): void
    {
        try {
            DB::transaction(function () use ($evaluator, $target, $scores) {
                // Serialize submissions by the same evaluator on databases with row locks.
                // Lock an existing row, not an evaluation that may not exist yet.
                $lockedEvaluator = User::whereKey($evaluator->getKey())->lockForUpdate()->firstOrFail();
                $currentTarget = User::findOrFail($target->getKey());
                $this->eligibility->authorize($lockedEvaluator, $currentTarget);

                if ($this->alreadySubmitted($lockedEvaluator, $currentTarget)) {
                    throw $this->duplicateSubmission($currentTarget);
                }

                $criteriaIds = Kriteria::orderBy('id_kriteria')->sharedLock()
                    ->get(['id_kriteria'])->modelKeys();

                if ($criteriaIds === []) {
                    throw ValidationException::withMessages([
                        'nilai' => 'Kriteria penilaian belum tersedia. Hubungi Admin.',
                    ]);
                }

                $validated = Validator::make(['nilai' => $scores], [
                    'nilai' => 'required|array|min:1',
                    'nilai.*' => [
                        'bail', 'required', 'integer', 'between:1,5',
                        static function (string $attribute, mixed $value, Closure $fail): void {
                            if (! is_int($value) && ! is_string($value)) {
                                $fail('Nilai harus berupa bilangan bulat.');
                            }
                        },
                    ],
                ], [
                    'nilai.required' => 'Seluruh kriteria wajib diberi nilai.',
                    'nilai.*.required' => 'Nilai kriteria wajib diisi.',
                    'nilai.*.integer' => 'Nilai harus berupa bilangan bulat.',
                    'nilai.*.between' => 'Nilai harus berada antara 1 dan 5.',
                ])->validate();

                $expectedKeys = array_map('strval', $criteriaIds);
                $submittedKeys = array_map('strval', array_keys($validated['nilai']));
                sort($expectedKeys, SORT_STRING);
                sort($submittedKeys, SORT_STRING);

                if ($submittedKeys !== $expectedKeys) {
                    throw ValidationException::withMessages([
                        'nilai' => 'Daftar kriteria tidak sesuai. Muat ulang formulir dan isi seluruh kriteria yang tersedia.',
                    ]);
                }

                $submittedAt = now();

                foreach ($criteriaIds as $criterionId) {
                    Penilaian::create([
                        'id_penilai' => $lockedEvaluator->getKey(),
                        'id_dinilai' => $currentTarget->getKey(),
                        'id_kriteria' => $criterionId,
                        'skor' => (int) $validated['nilai'][$criterionId],
                        'tanggal_penilaian' => $submittedAt,
                    ]);
                }
            }, attempts: 3);
        } catch (UniqueConstraintViolationException $exception) {
            // The transaction has already rolled back. Translate only a conflict for
            // this evaluator/target; unrelated database errors must remain visible.
            if (! $this->alreadySubmitted($evaluator, $target)) {
                throw $exception;
            }

            throw $this->duplicateSubmission($target);
        }
    }

    private function alreadySubmitted(User $evaluator, User $target): bool
    {
        return Penilaian::where('id_penilai', $evaluator->getKey())
            ->where('id_dinilai', $target->getKey())->exists();
    }

    private function duplicateSubmission(User $target): ValidationException
    {
        return ValidationException::withMessages([
            'error' => 'Anda sudah pernah menilai '.$target->nama.'. Penilaian hanya dapat dilakukan sekali.',
        ]);
    }
}
