<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthenticatedSessionController extends Controller
{
    // Login dos utilizadores
    public function create()
    {
        return view('home/index');
    }

    // Autenticação dos utilizadores
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $credentials = $request->only('email', 'password');

        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            // Eliminar eventual sessão de aluno
            $request->session()->forget([
                'eleve_id',
                'eleve_authenticated',
            ]);

            $request->session()->regenerate();

            RateLimiter::clear($request->throttleKey());

            return redirect()->route('home.welcome');
        }

        RateLimiter::hit($request->throttleKey());

        throw \Illuminate\Validation\ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    // Logout dos utilizadores
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}