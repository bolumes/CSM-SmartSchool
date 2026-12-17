<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            color: #1c359d;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #1c359d;
            color: white;
        }

        .left {
            text-align: left;
        }

        .total {
            font-weight: bold;
            background: #e8ecfa;
        }

        .approved {
            color: green;
            font-weight: bold;
        }

        .risk {
            color: red;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <h2>Relatório de Média por Disciplina</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Classe</th>
                <th>Disciplina</th>
                <th>Aprovados / Total</th>
                <th>Média</th>
                <th>Situação</th>
            </tr>
        </thead>

        <tbody>

            @php
                $totalAprovados = 0;
                $totalNotas = 0;
                $somaMedias = 0;
                $contador = 0;
            @endphp

            @forelse($resultados as $index => $item)

                @php
                    $totalAprovados += (int) $item->aprovados;
                    $totalNotas += (int) $item->total_notas;
                    $somaMedias += $item->media;
                    $contador++;
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td class="left">
                        {{ $item->classe }}
                    </td>

                    <td class="left">
                        {{ $item->disciplina }}
                    </td>

                    <td>
                        {{ $item->aprovados }}/{{ $item->total_notas }}
                    </td>

                    <td>
                        {{ number_format($item->media, 2, ',', '.') }}
                    </td>

                    <td>
                        @if($item->media >= 10)
                            <span class="approved">
                                Aprovado
                            </span>
                        @else
                            <span class="risk">
                                Em Risco
                            </span>
                        @endif
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6">
                        Nenhum resultado encontrado.
                    </td>
                </tr>

            @endforelse

            @php
                $mediaGeral = $contador > 0
                    ? $somaMedias / $contador
                    : 0;
            @endphp

            <tr class="total">
                <td colspan="3">
                    TOTAL GERAL
                </td>

                <td>
                    {{ $totalAprovados }}/{{ $totalNotas }}
                </td>

                <td>
                    {{ number_format($mediaGeral, 2, ',', '.') }}
                </td>

                <td>
                    {{ $mediaGeral >= 10 ? 'Aprovado' : 'Em Risco' }}
                </td>
            </tr>

        </tbody>
    </table>

    <div class="footer">
        Documento gerado em {{ now()->format('d/m/Y H:i') }}
    </div>

</body>

</html>