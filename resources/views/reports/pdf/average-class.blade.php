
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

        th, td {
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

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

<h2>Comparação de Assiduidade</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Turma</th>
            <th>Total de Registos</th>
            <th>Presenças</th>
            <th>Faltas</th>
            <th>Taxa de Assiduidade (%)</th>
        </tr>
    </thead>

    <tbody>

        @php
            $totalRegistos = 0;
            $totalPresencas = 0;
            $totalFaltas = 0;
        @endphp

        @forelse($turmas as $index => $item)

            @php
                $totalRegistos += (int) $item->total_registos;
                $totalPresencas += (int) $item->total_presencas;
                $totalFaltas += (int) $item->total_faltas;

                $taxa = $item->total_registos > 0
                    ? ($item->total_presencas / $item->total_registos) * 100
                    : 0;
            @endphp

            <tr>
                <td>{{ $index + 1 }}</td>

                <td class="left">
                    {{ $item->turma }}
                </td>

                <td>{{ $item->total_registos }}</td>

                <td>{{ $item->total_presencas }}</td>

                <td>{{ $item->total_faltas }}</td>

                <td>
                    {{ number_format($taxa, 2, ',', '.') }}%
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="6">
                    Nenhum registo encontrado.
                </td>
            </tr>

        @endforelse

        @php
            $taxaGeral = $totalRegistos > 0
                ? ($totalPresencas / $totalRegistos) * 100
                : 0;
        @endphp

        <tr class="total">
            <td colspan="2">TOTAL GERAL</td>
            <td>{{ $totalRegistos }}</td>
            <td>{{ $totalPresencas }}</td>
            <td>{{ $totalFaltas }}</td>
            <td>
                {{ number_format($taxaGeral, 2, ',', '.') }}%
            </td>
        </tr>

    </tbody>
</table>

<div class="footer">
    Documento gerado em {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>
