<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 🔒 Verificar si ya está bloqueado
        $this->ensureIsNotRateLimited($request);

        try {
            // Intentar autenticación
            $request->authenticate();

            // ✅ Login correcto → limpiar intentos
            RateLimiter::clear($this->throttleKey($request));

            $request->session()->regenerate();

            return redirect()->intended(RouteServiceProvider::HOME);

        } catch (\Illuminate\Auth\AuthenticationException $e) {

            // ❌ Login fallido → sumar intento (30 min)
            RateLimiter::hit($this->throttleKey($request), 1800);

            throw $e;
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Verificar límite de intentos
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey($request), 3)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => "Demasiados intentos. Intenta nuevamente en " . ceil($seconds / 60) . " minutos.",
        ]);
    }

    /**
     * Clave única por email + IP
     */
    protected function throttleKey(Request $request): string
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }
}
