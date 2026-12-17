<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Idiomas disponíveis
        $availableLocales = ['fr', 'pt', 'en'];

        // Verificar se foi selecionado um idioma
        $lang = $request->query('lang');

        if (in_array($lang, $availableLocales, true)) {
            // Guardar idioma na sessão
            $request->session()->put('locale', $lang);
        }

        // Recuperar idioma da sessão
        $locale = $request->session()->get('locale', 'fr');

        // Validar idioma
        if (!in_array($locale, $availableLocales, true)) {
            $locale = 'fr';
        }

        // Aplicar idioma ao Laravel
        app()->setLocale($locale);

        return $next($request);
    }
}