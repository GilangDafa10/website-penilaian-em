<?php

namespace App\Http\Controllers;

use App\Support\EvaluationReport;
use Inertia\Inertia;

class HasilNilaiController extends Controller
{
    public function index(EvaluationReport $report)
    {
        return Inertia::render('MainContent/HasilNilai', $report->build());
    }
}
