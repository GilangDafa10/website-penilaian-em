<?php

namespace App\Support;

use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;

class EvaluationReport
{
    public function build(): array
    {
        $criteria = Kriteria::orderBy('id_kriteria')->get();
        $raters = DB::table('penilaians')->select('id_dinilai')
            ->selectRaw('COUNT(DISTINCT id_penilai) as jumlah_penilai')->groupBy('id_dinilai');

        $aggregates = DB::table('penilaians as p')
            ->join('users as u', 'p.id_dinilai', '=', 'u.id_user')
            ->leftJoin('roles as r', 'u.role_id', '=', 'r.id')
            ->leftJoin('jabatans as j', 'u.id_jabatan', '=', 'j.id_jabatan')
            ->joinSub($raters, 'raters', fn ($join) => $join->on('raters.id_dinilai', '=', 'p.id_dinilai'))
            ->select('p.id_dinilai', 'u.nama', 'u.nim', 'r.nama_role as role', 'j.bidang', 'j.divisi', 'p.id_kriteria', 'raters.jumlah_penilai')
            ->selectRaw('AVG(p.skor) as rata_rata, MAX(p.tanggal_penilaian) as tanggal')
            ->groupBy('p.id_dinilai', 'u.nama', 'u.nim', 'r.nama_role', 'j.bidang', 'j.divisi', 'p.id_kriteria', 'raters.jumlah_penilai')
            ->orderBy('u.nama')->orderBy('p.id_dinilai')->get();

        $data = $aggregates->groupBy('id_dinilai')->map(function ($scores) use ($criteria) {
            $byCriterion = $scores->keyBy('id_kriteria');
            $values = [];
            $available = [];

            foreach ($criteria as $criterion) {
                $average = $byCriterion->get($criterion->id_kriteria)?->rata_rata;
                $value = $average === null ? null : round((float) $average, 2);
                $values[$criterion->id_kriteria] = $value ?? '-';
                if ($value !== null) {
                    $available[] = $value;
                }
            }

            $person = $scores->first();

            return [
                'id_user' => (int) $person->id_dinilai,
                'nama' => $person->nama,
                'nim' => $person->nim,
                'role' => $person->role,
                'bidang' => $person->bidang,
                'divisi' => $person->divisi,
                'jumlah_penilai' => (int) $person->jumlah_penilai,
                'tanggal' => $scores->max('tanggal') ?? '-',
                'nilai' => $values,
                'rata_rata_semua_kriteria' => $available === [] ? '-' : round(array_sum($available) / count($available), 2),
            ];
        })->values();

        return ['data' => $data, 'kriterias' => $criteria];
    }
}
