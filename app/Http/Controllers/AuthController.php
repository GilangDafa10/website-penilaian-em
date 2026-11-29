<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\User;
use App\Support\EvaluationReport;
use App\Support\EvaluationWorkspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    public function showLogin(): Response
    {
        return Inertia::render('Login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20',
            'password' => 'required|string',
            'remember' => 'sometimes|boolean',
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.string' => 'NIM harus berupa teks.',
            'nim.max' => 'NIM maksimal :max karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'remember.boolean' => 'Pilihan Ingat saya tidak valid.',
        ]);

        $key = 'login:'.hash('sha256', Str::lower(trim($validated['nim'])).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'nim' => 'Terlalu banyak percobaan login. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.',
            ]);
        }

        if (Auth::attempt([
            'nim' => trim($validated['nim']),
            'password' => $validated['password'],
        ], $request->boolean('remember'))) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            $intended = $request->session()->pull('url.intended');
            $sameOrigin = is_string($intended) && str_starts_with($intended, $request->getSchemeAndHttpHost().'/');
            $relative = is_string($intended) && str_starts_with($intended, '/') && ! str_starts_with($intended, '//');
            $safe = is_string($intended) && ! preg_match('/[\\\\\x00-\x1F\x7F]/', $intended);

            return redirect()->to($safe && ($sameOrigin || $relative) ? $intended : route('dashboard'))
                ->with('success', 'Berhasil masuk. Selamat datang kembali!')
                ->with('toast_id', (string) Str::uuid());
        }

        RateLimiter::hit($key, 60);

        throw ValidationException::withMessages([
            'nim' => 'NIM atau password tidak sesuai. Periksa kembali data Anda.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil keluar dari akun.')
            ->with('toast_id', (string) Str::uuid());
    }

    public function showDashboard(EvaluationWorkspace $workspace, EvaluationReport $report): Response
    {
        $user = Auth::user()->load('role', 'jabatan');

        if ($user->role?->nama_role === 'Admin') {
            $results = $report->build();
            $members = User::whereHas('role', fn ($query) => $query->whereIn('nama_role', ['Kahim', 'Wakahim', 'Kabid', 'Kadiv', 'Staff']));

            return Inertia::render('MainContent/Dashboard', [
                'overview' => [
                    'members' => (clone $members)->count(),
                    'assessed' => Penilaian::distinct()->count('id_dinilai'),
                    'raters' => Penilaian::distinct()->count('id_penilai'),
                    'criteria' => $results['kriterias']->count(),
                    'unassigned' => (clone $members)->whereNull('id_jabatan')->count(),
                ],
                'reportPreview' => $results['data']->take(5)->values(),
                'kriterias' => $results['kriterias'],
            ]);
        }

        $targets = $workspace->targetsFor($user);

        return Inertia::render('MainContent/Dashboard', [
            'targets' => $targets,
            'evaluation' => $workspace->progress($targets),
        ]);
    }
}
