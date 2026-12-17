<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel do aluno</title>
</head>
<body>
    <h1>Bem-vindo, {{ $eleve->nome ?? $eleve->matricula }}</h1>

    <p>
        Matrícula: {{ $eleve->matricula }}
    </p>

    <p>
        Email: {{ $eleve->email }}
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Terminar sessão</button>
    </form>
</body>
</html>