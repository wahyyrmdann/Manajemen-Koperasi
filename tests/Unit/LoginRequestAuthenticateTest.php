<?php

namespace Tests\Unit;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class LoginRequestAuthenticateTest extends TestCase
{
    use RefreshDatabase;

    private function makeLoginRequest(string $email, string $password, bool $remember = false): LoginRequest
    {
        $request = LoginRequest::create('/login', 'POST', [
            'email' => $email,
            'password' => $password,
            'remember' => $remember,
        ]);

        $request->setContainer($this->app);

        return $request;
    }

    /**
     * WB-TS-01: ensureIsNotRateLimited() melempar ValidationException saat rate limit terlampaui.
     */
    public function test_authenticate_throws_exception_when_rate_limited(): void
    {
        $request = $this->makeLoginRequest('admin@koperasi.test', 'password123');
        $key = $request->throttleKey();

        for ($i = 0; $i < 5; $i++) {
            RateLimiter::hit($key);
        }

        $this->expectException(ValidationException::class);

        $request->authenticate();
    }

    /**
     * WB-TS-02: Percabangan alias 'admin' mencocokkan email 'admin@koperasi.test'.
     */
    public function test_authenticate_succeeds_with_admin_alias(): void
    {
        $user = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@koperasi.test',
            'password' => Hash::make('password123'),
        ]);

        $request = $this->makeLoginRequest('admin', 'password123');
        $request->authenticate();

        $this->assertAuthenticatedAs($user);
    }

    /**
     * WB-TS-03: Percabangan alias 'administrator' mencocokkan name 'admin'.
     */
    public function test_authenticate_succeeds_with_administrator_alias(): void
    {
        $user = User::factory()->create([
            'name' => 'admin',
            'email' => 'other@koperasi.test',
            'password' => Hash::make('password123'),
        ]);

        $request = $this->makeLoginRequest('administrator', 'password123');
        $request->authenticate();

        $this->assertAuthenticatedAs($user);
    }

    /**
     * WB-TS-04: Kondisi !$user || !Hash::check() menambah hit RateLimiter dan melempar ValidationException.
     */
    public function test_authenticate_fails_and_hits_rate_limiter_on_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'anggota@koperasi.test',
            'password' => Hash::make('password123'),
        ]);

        $request = $this->makeLoginRequest('anggota@koperasi.test', 'wrong-password');
        $key = $request->throttleKey();
        RateLimiter::clear($key);

        try {
            $request->authenticate();
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('email', $e->errors());
            $this->assertEquals(1, RateLimiter::attempts($key));
            $this->assertGuest();
        }
    }

    /**
     * WB-TS-05: Jalur sukses memanggil Auth::login() dan membersihkan RateLimiter.
     */
    public function test_authenticate_logs_in_user_and_clears_rate_limiter_on_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'anggota@koperasi.test',
            'password' => Hash::make('password123'),
        ]);

        $request = $this->makeLoginRequest('anggota@koperasi.test', 'password123', true);
        $key = $request->throttleKey();
        RateLimiter::hit($key);

        $request->authenticate();

        $this->assertAuthenticatedAs($user);
        $this->assertEquals(0, RateLimiter::attempts($key));
    }
}
