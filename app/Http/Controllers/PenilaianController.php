<?php

namespace App\Http\Controllers;

use App\Actions\SubmitEvaluation;
use App\Models\Kriteria;
use App\Models\User;
use App\Support\EvaluationEligibility;
use App\Support\EvaluationWorkspace;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PenilaianController extends Controller
{
    public function __construct(private EvaluationEligibility $eligibility) {}

    public function index(Request $request, EvaluationWorkspace $workspace)
    {
        $user = $request->user();
        $targets = $workspace->targetsFor($user);
        $filters = $request->validate(['search' => 'nullable|string|max:100']);

        return Inertia::render('Penilaian/Index', [
            'daftarTarget' => $targets,
            'evaluation' => $workspace->progress($targets),
            'filters' => ['search' => $filters['search'] ?? ''],
        ]);
    }

    public function create(Request $request, string $nim_dinilai)
    {
        $target = User::where('nim', $nim_dinilai)
            ->with('jabatan', 'role')
            ->firstOrFail();

        $this->eligibility->authorize($request->user(), $target);

        return Inertia::render('Penilaian/Create', [
            'target' => $target,
            'kriteria' => Kriteria::orderBy('id_kriteria')->get(),
        ]);
    }

    public function store(Request $request, SubmitEvaluation $submission)
    {
        $validated = $request->validate([
            'nim_dinilai' => 'required|string|exists:users,nim',
            'nilai' => 'required|array',
        ]);

        $targetUser = User::where('nim', $validated['nim_dinilai'])->firstOrFail();
        $submission->submit($request->user(), $targetUser, $validated['nilai']);

        return redirect()
            ->route('penilaian.index')
            ->with('evaluation_submitted', ['nama' => $targetUser->nama])
            ->with('success', 'Penilaian berhasil disimpan.');
    }

    public function show(string $nim_dinilai)
    {
        User::where('nim', $nim_dinilai)->firstOrFail();

        // The legacy detail page exposed individual raters and has no Vue page.
        // Admins use the existing aggregate results page instead.
        return redirect()->route('hasilnilai.index');
    }
}
