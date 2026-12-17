<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        // Middleware para gerir os idiomas
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // Redirecionar utilizadores não autenticados
        $middleware->redirectGuestsTo('/');

        // Middleware personalizado para alunos
        $middleware->alias([
            'aluno.auth' => \App\Http\Middleware\AlunoAuth::class,
            'smartschool.auth' => \App\Http\Middleware\SmartSchoolAuth::class,
        ]);
        

    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    ->create();