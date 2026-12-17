<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Eleve;
use Symfony\Component\HttpFoundation\Response;

class SmartSchoolAuth
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // 1. Verificar utilizadores normais
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        // 2. Verificar alunos
        $eleveId = $request->session()->get('eleve_id');

        $autenticado = $request->session()->get(
            'eleve_authenticated',
            false
        );

        if (
            $autenticado === true &&
            $eleveId &&
            Eleve::whereKey($eleveId)->exists()
        ) {
            return $next($request);
        }

        // 3. Limpar sessão inválida
        $request->session()->forget([
            'eleve_id',
            'eleve_authenticated',
        ]);

        return redirect()->route('login');
    }
}