<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">

    <title>Todos Horários Professores</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#1c359d;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #000;
            padding:6px;
            text-align:center;
        }

        th{
            background:#f2f2f2;
            font-weight:bold;
        }

        .prof{
            font-weight:bold;
            color:#1c359d;
        }

        .empty{
            color:gray;
            font-style:italic;
        }

        .page-break{
            page-break-after: always;
        }

    </style>

</head>

<body>

<h2>Todos Horários dos Professores</h2>

@foreach($professors as $professor)

    <h3 style="
        color:#1c359d;
        margin-bottom:15px;
        border-bottom:2px solid #1c359d;
        padding-bottom:5px;
    ">
        {{ $professor->firstname }} {{ $professor->lastname }}
    </h3>

    <table>

        <thead>
            <tr>
                <th>Classe</th>
                <th>Dia da Semana</th>
                <th>Sala</th>
                <th>Disciplina</th>
                <th>Data</th>
                <th>Hora de Início</th>
                <th>Hora de Fim</th>
            </tr>
        </thead>

        <tbody>

        @php
            $hasEvents = false;
        @endphp

        @foreach($professor->events as $event)

            @foreach($event->progevents as $room)

                @php
                    $hasEvents = true;
                @endphp

                <tr>

                    <td>
                        {{ $event->classe->code ?? '-' }}
                    </td>
                    
                    <td>
                        {{ $room->day_of_week ?? '-' }}
                    </td>

                    <td>
                        {{ $room->sala->name ?? '-' }}
                    </td>

                    <td>
                        {{ $event->matiere->name ?? '-' }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($room->date)->format('d-m-Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($room->start)->format('H:i') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($room->end)->format('H:i') }}
                    </td>

                </tr>

            @endforeach

        @endforeach

        @if(!$hasEvents)

            <tr>
                <td colspan="6" class="empty">
                    Nenhum horário agendado para este professor.
                </td>
            </tr>

        @endif

        </tbody>

    </table>

    @if(!$loop->last)
        <div class="page-break"></div>
    @endif

@endforeach

</body>

</html>