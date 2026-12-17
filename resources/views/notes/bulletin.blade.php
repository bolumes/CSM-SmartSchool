<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Bulletin de Notes</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            margin:25px;
        }

        .header{
            text-align:center;
            border-bottom:2px solid #000;
            padding-bottom:10px;
            margin-bottom:20px;
        }

        .header h1{
            margin:0;
            font-size:22px;
        }

        .header h2{
            margin:5px 0;
            font-size:18px;
        }

        .info-table{
            width:100%;
            margin-bottom:20px;
        }

        .info-table td{
            border:none;
            padding:6px;
        }

        .trimester-title{
            background:#1c359d;
            color:white;
            padding:8px;
            margin-top:20px;
            font-weight:bold;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#e5e7eb;
        }

        th,td{
            border:1px solid #000;
            padding:8px;
            text-align:center;
        }

        .success{
            color:green;
            font-weight:bold;
        }

        .danger{
            color:red;
            font-weight:bold;
        }

        .moyenne{
            margin-top:8px;
            padding:8px;
            background:#f3f4f6;
            font-weight:bold;
        }

        .footer{
            margin-top:50px;
        }

        .signature{
            width:100%;
        }

        .signature td{
            border:none;
            text-align:center;
            padding-top:50px;
        }

    </style>

</head>

<body>

@php
    $mg = $eleve->notes->avg('nota');
@endphp

<div class="header">

    <h1>CSM SMARTSCHOOL</h1>

    <h2>BULLETIN DE NOTES</h2>

</div>

<table class="info-table">

    <tr>
        <td>
            <strong>Matricule :</strong>
            {{ $eleve->matricula }}
        </td>

        <td>
            <strong>Classe :</strong>
            {{ $eleve->inscriptions->first()?->classe?->code ?? '-' }}
        </td>
    </tr>

    <tr>
        <td>
            <strong>Nom :</strong>
            {{ $eleve->nome }}
            {{ $eleve->apelido }}
        </td>

        <td>
            <strong>Année Scolaire :</strong>
            {{ $eleve->notes->first()->ano_letivo ?? '-' }}
        </td>
    </tr>

    <tr>
        <td>
            <strong>Total des Notes :</strong>
            {{ $eleve->notes->count() }}
        </td>

        <td>
            <strong>Moyenne Générale :</strong>
            {{ number_format($mg,2) }}
        </td>
    </tr>

</table>

@foreach($trimestres as $trimestre => $matieres)

    <div class="trimester-title">
        {{ $trimestre }}º TRIMESTRE
    </div>

    <table>

        <thead>
            <tr>
                <th>Matière</th>
                <th>Notes</th>
                <th>Moyenne</th>
                <th>Observation</th>
            </tr>
        </thead>

        <tbody>

        @php
            $mediaGeral = 0;
            $contador = 0;
        @endphp

        @foreach($matieres as $item)

            @php
                $media = $item['notes']->avg('nota');

                $mediaGeral += $media;

                $contador++;
            @endphp

            <tr>

                <td>
                    {{ $item['matiere']->name }}
                </td>

                <td>

                    @foreach($item['notes'] as $note)

                        {{ $note->nota }}

                        @if(!$loop->last)
                            ,
                        @endif

                    @endforeach

                </td>

                <td>
                    {{ number_format($media,2) }}
                </td>

                <td>

                    @if($media >= 10)

                        <span class="success">
                            Validé
                        </span>

                    @else

                        <span class="danger">
                            Échec
                        </span>

                    @endif

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

    <div class="moyenne">

        Moyenne du {{ $trimestre }}º Trimestre :

        {{ $contador > 0
            ? number_format($mediaGeral / $contador,2)
            : '0.00'
        }}

    </div>

@endforeach

<br>

<div class="moyenne">

    MOYENNE GÉNÉRALE ANNUELLE :

    {{ number_format($mg,2) }}

    |

    RÉSULTAT :

    @if($mg >= 10)
        ADMIS(E)
    @else
        AJOURNÉ(E)
    @endif

</div>

<div class="footer">

    <table class="signature">

        <tr>

            <td>
                Le Titulaire
            </td>

            <td>
                Le Directeur Pédagogique
            </td>

        </tr>

    </table>

</div>

</body>
</html>