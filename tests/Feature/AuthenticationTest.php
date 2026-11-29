<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\EvaluationTestCase;

class AuthenticationTest extends EvaluationTestCase
{
    private function account(string $role = 'Staff'): User
    {
        $user = $this->member($role);
        $user->password = Hash::make('ValidPassword!42');
        $user->save();

        return $user;
    }

    private function credentials(User $user, string $password = 'ValidPassword!42'): array
    {
        return ['nim' => $user->nim, 'password' => $password];
    }

    private function limiterKey(User $user, string $ip = '127.0.0.1'): string
    {
        return 'login:'.hash('sha256', Str::lower($user->nim).'|'.$ip);
    }

    public static function protectedRoutes(): iterable
    {
        foreach ([
            ['GET', '/dashboard'],
            ['POST', '/logout'],
            ['GET', '/usercontrol'],
            ['GET', '/usercontrol/create'],
            ['POST', '/usercontrol'],
            ['GET', '/hasilnilai'],
            ['GET', '/penilaian'],
            ['GET', '/penilaian/create/N1'],
            ['POST', '/penilaian'],
            ['GET', '/penilaian/N1'],
            ['GET', '/profil'],
            ['POST', '/profil'],
        ] as [$method, $path]) {
            yield "$method $path" => [$method, $path];
        }
    }

    #[DataProvider('protectedRoutes')]
    public function test_guests_are_redirected_to_login_before_protected_handlers_run(string $method, string $path): void
    {
        $this->call($method, $path)->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_can_open_both_login_addresses(): void
    {
        $this->get('/')->assertInertia(fn (Assert $page) => $page->component('Login'));
        $this->get('/login')->assertInertia(fn (Assert $page) => $page->component('Login'));
    }

    public function test_login_handles_cache_control_headers_with_excessive_whitespace(): void
    {
        // Regression for CVE-2026-108082: the old parser exhausted its regex
        // backtrack limit and silently dropped these incoming directives.
        $header = 'public'.str_repeat(' ', 18).', max-age=60';
        $request = \Illuminate\Http\Request::create('/login', 'GET', server: [
            'HTTP_CACHE_CONTROL' => $header,
        ]);

        $this->assertTrue($request->headers->hasCacheControlDirective('public'));
        $this->assertSame('60', $request->headers->getCacheControlDirective('max-age'));
        $this->withHeaders(['Cache-Control' => $header])->get('/login')
            ->assertOk()->assertInertia(fn (Assert $page) => $page->component('Login'));
    }

    public function test_signed_in_users_cannot_open_or_submit_login_again(): void
    {
        $user = $this->account();
        $this->actingAs($user)->get('/')->assertRedirect(route('dashboard'));
        $this->get('/login')->assertRedirect(route('dashboard'));
        $this->post('/login', $this->credentials($user))->assertRedirect(route('dashboard'));
    }

    public function test_valid_login_regenerates_session_and_allows_dashboard(): void
    {
        $user = $this->account();
        $this->withSession(['pre_login' => 'retained']);
        $oldId = session()->getId();

        $this->post('/login', $this->credentials($user))->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldId, session()->getId());
        $this->assertSame('retained', session('pre_login'));
        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->component('MainContent/Dashboard')
            ->where('auth.user.nim', $user->nim)
            ->missing('auth.user.password'));
    }

    public function test_invalid_login_uses_nim_error_and_does_not_flash_password(): void
    {
        $user = $this->account();
        $this->from('/login')->post('/login', $this->credentials($user, 'WrongPassword!'))
            ->assertRedirect('/login')->assertSessionHasErrors('nim');

        $this->assertGuest();
        $this->assertSame($user->nim, session()->getOldInput('nim'));
        $this->assertNull(session()->getOldInput('password'));
        $this->get('/login')->assertInertia(fn (Assert $page) => $page
            ->where('errors.nim', 'NIM atau password tidak sesuai. Periksa kembali data Anda.'));
    }

    public function test_login_and_logout_share_distinct_success_toasts_at_their_destinations(): void
    {
        $user = $this->account();
        $this->post('/login', $this->credentials($user))->assertRedirect('/dashboard')
            ->assertSessionHas('toast_id', fn ($id) => Str::isUuid($id));
        $loginId = session('toast_id');
        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page->where('flash.toast', [
            'id' => $loginId, 'message' => 'Berhasil masuk. Selamat datang kembali!', 'tone' => 'success',
        ]));

        $this->post('/logout')->assertRedirect('/login')
            ->assertSessionHas('toast_id', fn ($id) => Str::isUuid($id));
        $this->assertGuest();
        $logoutId = session('toast_id');
        $this->assertNotSame($loginId, $logoutId);
        $this->get('/login')->assertInertia(fn (Assert $page) => $page->where('flash.toast', [
            'id' => $logoutId, 'message' => 'Anda berhasil keluar dari akun.', 'tone' => 'success',
        ]));
        $this->get('/login')->assertInertia(fn (Assert $page) => $page->where('flash.toast', null));
    }

    public function test_empty_login_fields_have_readable_errors_without_success_metadata_or_password_input(): void
    {
        $this->from('/login')->post('/login', ['nim' => '', 'password' => ''])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['nim' => 'NIM wajib diisi.', 'password' => 'Password wajib diisi.'])
            ->assertSessionMissing('toast_id');
        $this->assertGuest();
        $this->assertNull(session()->getOldInput('password'));
    }

    public function test_login_validation_does_not_attempt_authentication_for_invalid_shapes(): void
    {
        foreach ([
            ['nim' => ['N1'], 'password' => 'secret'],
            ['nim' => 'N1', 'password' => ['secret']],
            ['nim' => 'N1', 'password' => 'secret', 'remember' => 'not-a-boolean'],
            ['nim' => str_repeat('N', 21), 'password' => 'secret'],
        ] as $payload) {
            $this->postJson('/login', $payload)->assertUnprocessable();
            $this->assertGuest();
        }
    }

    public function test_five_failed_attempts_block_even_correct_credentials_until_expiry(): void
    {
        $user = $this->account();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/login', $this->credentials($user, 'WrongPassword!'))
                ->assertUnprocessable()
                ->assertJsonPath('errors.nim.0', 'NIM atau password tidak sesuai. Periksa kembali data Anda.');
        }

        $this->postJson('/login', $this->credentials($user))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nim')
            ->assertJsonPath('errors.nim.0', fn ($message) => str_contains($message, 'Terlalu banyak percobaan login'));
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/login', $this->credentials($user))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_successful_login_clears_previous_failed_attempts(): void
    {
        $user = $this->account();

        for ($attempt = 0; $attempt < 4; $attempt++) {
            $this->postJson('/login', $this->credentials($user, 'WrongPassword!'))->assertUnprocessable();
        }

        $this->assertSame(4, RateLimiter::attempts($this->limiterKey($user)));
        $this->post('/login', $this->credentials($user))->assertRedirect(route('dashboard'));
        $this->assertSame(0, RateLimiter::attempts($this->limiterKey($user)));
    }

    public function test_rate_limit_is_scoped_to_nim_and_ip(): void
    {
        $blockedUser = $this->account();
        $otherUser = $this->account();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.1'])
                ->postJson('/login', $this->credentials($blockedUser, 'WrongPassword!'))->assertUnprocessable();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.1'])
            ->post('/login', $this->credentials($otherUser))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($otherUser);
        $this->post('/logout')->assertRedirect(route('login'));

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.2'])
            ->post('/login', $this->credentials($blockedUser))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($blockedUser);
    }

    public function test_remember_me_creates_recaller_cookie_and_token(): void
    {
        $user = $this->account();
        $this->post('/login', [...$this->credentials($user), 'remember' => true])
            ->assertRedirect(route('dashboard'))
            ->assertCookie(Auth::guard()->getRecallerName());

        $this->assertNotEmpty($user->fresh()->remember_token);
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_invalidates_session_and_refreshes_csrf_token(): void
    {
        $user = $this->account();
        $this->post('/login', $this->credentials($user))->assertRedirect();
        $this->withSession(['private_marker' => 'discard', '_token' => 'old-token']);
        $oldId = session()->getId();

        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertNull(session('private_marker'));
        $this->assertNotSame($oldId, session()->getId());
        $this->assertNotSame('old-token', session()->token());
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public static function intendedAddresses(): iterable
    {
        yield 'relative application address' => ['/penilaian', '/penilaian'];
        yield 'same origin absolute address' => ['http://localhost/penilaian', 'http://localhost/penilaian'];
        yield 'external address' => ['https://example.invalid/steal', '/dashboard'];
        yield 'protocol relative address' => ['//example.invalid/steal', '/dashboard'];
        yield 'lookalike host' => ['http://localhost.example.invalid/steal', '/dashboard'];
        yield 'backslash address' => ['/\\example.invalid/steal', '/dashboard'];
    }

    #[DataProvider('intendedAddresses')]
    public function test_login_only_honors_application_intended_addresses(string $intended, string $expected): void
    {
        $user = $this->account();
        $this->withSession(['url.intended' => $intended])->post('/login', $this->credentials($user))
            ->assertRedirect($expected);
        $this->assertNull(session('url.intended'));
    }
}
