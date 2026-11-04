<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class EvaluationEligibility
{
    private const EVALUATOR_ROLES = ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff'];

    /**
     * The same query controls both the visible targets and direct requests.
     * Missing organizational assignments must never match other missing assignments.
     */
    public function targetsFor(User $evaluator): Builder
    {
        $query = User::query()
            ->whereKeyNot($evaluator->getKey())
            ->whereHas('role', fn (Builder $role) => $role->whereIn('nama_role', self::EVALUATOR_ROLES));

        $role = $evaluator->role?->nama_role;
        $bidang = $evaluator->jabatan?->bidang;
        $divisi = $evaluator->jabatan?->divisi;
        $hasBidang = is_string($bidang) && trim($bidang) !== '';
        $hasDivisi = is_string($divisi) && trim($divisi) !== '';

        if (in_array($role, ['Kahim', 'Wakahim'], true)) {
            return $query->whereHas('role', fn (Builder $role) => $role->where('nama_role', '!=', 'Staff'));
        }

        if (! in_array($role, ['Kabid', 'Kadiv', 'Staff'], true)
            || ($role === 'Kabid' && ! $hasBidang)
            || (! $hasBidang && ! $hasDivisi)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $targets) use ($role, $bidang, $divisi, $hasBidang, $hasDivisi) {
            $targets->whereHas('role', fn (Builder $role) => $role->whereIn('nama_role', ['Kahim', 'Wakahim']));

            if ($role === 'Kabid') {
                $targets->orWhereHas('jabatan', fn (Builder $jabatan) => $jabatan->where('bidang', $bidang));

                return;
            }

            if ($hasBidang) {
                $targets->orWhere(function (Builder $target) use ($bidang) {
                    $target->whereHas('role', fn (Builder $role) => $role->where('nama_role', 'Kabid'))
                        ->whereHas('jabatan', fn (Builder $jabatan) => $jabatan->where('bidang', $bidang));
                });
            }

            // A divisi name alone is insufficient: it can recur in another bidang.
            if ($hasBidang && $hasDivisi) {
                $targets->orWhere(function (Builder $target) use ($role, $bidang, $divisi) {
                    $target->whereHas('role', fn (Builder $targetRole) => $targetRole->whereIn(
                        'nama_role', $role === 'Kadiv' ? ['Staff'] : ['Kadiv', 'Staff']
                    ))->whereHas('jabatan', fn (Builder $jabatan) => $jabatan
                        ->where('bidang', $bidang)->where('divisi', $divisi));
                });
            }
        });
    }

    public function authorize(User $evaluator, User $target): void
    {
        abort_unless(
            $this->targetsFor($evaluator)->whereKey($target->getKey())->exists(),
            403,
            'Anda tidak berwenang menilai pengguna ini.'
        );
    }
}
