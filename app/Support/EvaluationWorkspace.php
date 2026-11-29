<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class EvaluationWorkspace
{
    public function __construct(private EvaluationEligibility $eligibility) {}

    public function targetsFor(User $evaluator): Collection
    {
        return $this->eligibility->targetsFor($evaluator)
            ->with('role', 'jabatan')
            ->withExists(['receivedEvaluations as sudah_dinilai' => fn (Builder $query) => $query
                ->where('id_penilai', $evaluator->getKey())])
            ->orderBy('users.nama')->orderBy('users.id_user')->get();
    }

    public function progress(Collection $targets): array
    {
        $completed = $targets->where('sudah_dinilai', true)->count();

        return ['total' => $targets->count(), 'completed' => $completed, 'remaining' => $targets->count() - $completed];
    }
}
