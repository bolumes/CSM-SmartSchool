<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>

        body{
            font-family: DejaVu Sans;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #000;
            padding:8px;
        }

        th{
            background:#1c359d;
            color:white;
        }

        .text-center{
            text-align:center;
        }

    </style>
</head>
<body>

<h2>Ranking dos Melhores Alunos</h2>

<table>

    <thead>
        <tr>
            <th>#</th>
            <th>Aluno</th>
            <th>Turma</th>
            <th>Média</th>
            <th>Menção</th>
        </tr>
    </thead>

    <tbody>

    @foreach($resultados as $index => $item)

        <tr>

            <td class="text-center">
                {{ $index + 1 }}
            </td>

            <td class="text-center">
                {{ $item->aluno }}
            </td>

            <td class="text-center">
                {{ $item->classe }}
            </td>

            <td class="text-center">
                {{ number_format($item->media,2) }}
            </td>

            <td class="text-center">

                @if($item->media >= 18)
                    Excellent
                @elseif($item->media >= 16)
                    Très Bien
                @elseif($item->media >= 14)
                    Bien
                @elseif($item->media >= 12)
                    Assez Bien
                @elseif($item->media >= 10)
                    Passable
                @else
                    Insuffisant
                @endif

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

</body>
</html>