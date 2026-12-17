<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AlunoAuthenticatedSessionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORMULÁRIO DE LOGIN DOS ALUNOS
    |--------------------------------------------------------------------------
    */

    public function create(Request $request): RedirectResponse
    {
        // Verificar se o aluno já está autenticado
        if (
            $request->session()->get('eleve_authenticated') === true &&
            $request->session()->has('eleve_id')
        ) {
            return redirect()->route('home.welcome');
        }

        // O formulário encontra-se no modal da página inicial
        return redirect()
            ->route('home.index')
            ->withInput([
                'auth_type' => 'eleve',
            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | AUTENTICAÇÃO EXCLUSIVA DOS ALUNOS
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        // Validar os dados recebidos
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Normalizar o email
        $email = strtolower(trim($credentials['email']));

        // Identificador para limitar tentativas de login
        $key = 'aluno-login:' . $email . '|' . $request->ip();

        /*
        |--------------------------------------------------------------------------
        | PROTEÇÃO CONTRA TENTATIVAS EXCESSIVAS
        |--------------------------------------------------------------------------
        */

        if (RateLimiter::tooManyAttempts($key, 5)) {

            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Demasiadas tentativas de autenticação. "
                    . "Tenta novamente dentro de {$seconds} segundos.",
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | PROCURAR ALUNO NA BASE DE DADOS
        |--------------------------------------------------------------------------
        */

        $eleve = Eleve::where('email', $email)->first();


        /*
        |--------------------------------------------------------------------------
        | VERIFICAR CREDENCIAIS
        |--------------------------------------------------------------------------
        */

        if (
            !$eleve ||
            empty($eleve->password) ||
            !Hash::check($credentials['password'], $eleve->password)
        ) {

            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'Email ou palavra-passe incorretos.',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | TERMINAR EVENTUAL AUTENTICAÇÃO ADMINISTRATIVA
        |--------------------------------------------------------------------------
        */

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }


        /*
        |--------------------------------------------------------------------------
        | SEGURANÇA DA SESSÃO
        |--------------------------------------------------------------------------
        */

        // Regenerar o identificador da sessão
        $request->session()->regenerate();

        // Guardar a autenticação do aluno
        $request->session()->put([
            'eleve_id' => $eleve->id,
            'eleve_authenticated' => true,
        ]);


        /*
        |--------------------------------------------------------------------------
        | LIMPAR TENTATIVAS DE LOGIN
        |--------------------------------------------------------------------------
        */

        RateLimiter::clear($key);


        /*
        |--------------------------------------------------------------------------
        | REDIRECIONAMENTO PARA O PAINEL
        |--------------------------------------------------------------------------
        */

        return redirect()->route('home.welcome');
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT EXCLUSIVO DOS ALUNOS
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request): RedirectResponse
    {
        // Remover os dados de autenticação do aluno
        $request->session()->forget([
            'eleve_id',
            'eleve_authenticated',
        ]);

        // Invalidar a sessão
        $request->session()->invalidate();

        // Gerar novo token CSRF
        $request->session()->regenerateToken();

        // Regressar à página de login dos alunos
        return redirect()->route('aluno.login');
    }
}