<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class HasilNilaiController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::orderBy('id_kriteria')->get();

        $aggregates = DB::table('penilaians as p')
            ->join('users as u', 'p.id_dinilai', '=', 'u.id_user')
            ->select('p.id_dinilai', 'u.nama', 'p.id_kriteria')
            ->selectRaw('AVG(p.skor) as rata_rata, MAX(p.tanggal_penilaian) as tanggal')
            ->groupBy('p.id_dinilai', 'u.nama', 'p.id_kriteria')
            ->orderBy('u.nama')->orderBy('p.id_dinilai')
            ->get();

        $data = $aggregates->groupBy('id_dinilai')->map(function ($scores) use ($kriterias) {
            $byCriterion = $scores->keyBy('id_kriteria');
            $values = [];
            $available = [];

            foreach ($kriterias as $criterion) {
                $average = $byCriterion->get($criterion->id_kriteria)?->rata_rata;
                $value = $average === null ? null : round((float) $average, 2);
                $values[$criterion->id_kriteria] = $value ?? '-';

                if ($value !== null) {
                    $available[] = $value;
                }
            }

            return [
                'nama' => $scores->first()->nama,
                'tanggal' => $scores->max('tanggal') ?? '-',
                'nilai' => $values,
                // Preserve the existing unweighted mean of rounded criterion averages.
                'rata_rata_semua_kriteria' => $available === []
                    ? '-' : round(array_sum($available) / count($available), 2),
            ];
        })->values();

        return Inertia::render('MainContent/HasilNilai', [
            'data' => $data,
            'kriterias' => $kriterias,
        ]);
    }
}
