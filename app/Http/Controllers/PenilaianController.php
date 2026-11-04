<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Support\EvaluationEligibility;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PenilaianController extends Controller
{
    public function __construct(private EvaluationEligibility $eligibility) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $daftarTarget = $this->eligibility->targetsFor($user)
            ->with('jabatan', 'role')
            ->get();

        $daftarTargetWithStatus = $daftarTarget->map(function ($target) use ($user) {
            $target->sudah_dinilai = Penilaian::where('id_penilai', $user->id_user)
                ->where('id_dinilai', $target->id_user)
                ->exists();

            return $target;
        });

        return Inertia::render('Penilaian/Index', [
            'daftarTarget' => $daftarTargetWithStatus,
            'auth' => [
                'user' => $user->load('role', 'jabatan'),
            ],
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
            'kriteria' => Kriteria::all(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'nim_dinilai' => 'required|exists:users,nim',
            'nilai' => 'required|array|min:1',
            'nilai.*' => 'required|integer|between:1,5',
        ]);

        $targetUser = User::where('nim', $request->nim_dinilai)->firstOrFail();

        $this->eligibility->authorize($user, $targetUser);

        $sudahPernilai = Penilaian::where('id_penilai', $user->id_user)
            ->where('id_dinilai', $targetUser->id_user)
            ->exists();

        if ($sudahPernilai) {
            return back()->withErrors(['error' => 'Anda sudah pernah menilai '.$targetUser->nama.'. Penilaian hanya dapat dilakukan sekali.']);
        }

        foreach ($request->nilai as $kriteriaId => $skor) {
            Penilaian::create([
                'id_penilai' => $user->id_user,
                'id_dinilai' => $targetUser->id_user,
                'id_kriteria' => $kriteriaId,
                'skor' => $skor,
                'tanggal_penilaian' => now(),
            ]);
        }

        return redirect()
            ->route('penilaian.index', $targetUser->nim)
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
