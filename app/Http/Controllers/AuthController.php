<?php

namespace App\Http\Controllers;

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

            return redirect()->to($safe && ($sameOrigin || $relative) ? $intended : route('dashboard'));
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

        return redirect()->route('login');
    }

    public function showDashboard(): Response
    {
        $user = Auth::user()->load('role', 'jabatan');

        return Inertia::render('MainContent/Dashboard', [
            'auth' => [
                'user' => $user,
            ],
        ]);
    }
}
