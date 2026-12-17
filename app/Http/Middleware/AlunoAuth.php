<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Eleve;
use Symfony\Component\HttpFoundation\Response;

class AlunoAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Recuperar os dados da sessão do aluno
        $eleveId = $request->session()->get('eleve_id');

        $autenticado = $request->session()->get(
            'eleve_authenticated',
            false
        );

        // Verificar se o aluno está autenticado
        if (
            !$autenticado ||
            !$eleveId ||
            !Eleve::whereKey($eleveId)->exists()
        ) {

            // Limpar os dados da sessão do aluno
            $request->session()->forget([
                'eleve_id',
                'eleve_authenticated',
            ]);

            // Redirecionar para o login exclusivo dos alunos
            return redirect()
                ->route('aluno.login')
                ->withErrors([
                    'email' => 'Inicia sessão como aluno para continuar.'
                ]);
        }

        // Permitir acesso ao painel do aluno
        return $next($request);
    }
}