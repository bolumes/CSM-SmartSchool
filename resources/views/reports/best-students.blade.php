<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool - Melhores Alunos</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <style>

        body{
            background:#f4f6fb;
        }

        fieldset{
            background:#fff;
            padding:20px;
            border-radius:15px;
            box-shadow:0 4px 20px rgba(0,0,0,.08);
            max-width:1100px;
            margin:20px auto;
        }

        .form-container{
            max-width:900px;
            margin:0 auto;
        }

        .form-row{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
            margin-bottom:18px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group label{
            font-weight:600;
            color:#1c359d;
            margin-bottom:8px;
        }

        .form-control{
            width:100%;
            padding:12px 15px;
            border:1px solid #d7dce5;
            border-radius:10px;
            background:#fafbff;
        }

        .form-control:focus{
            outline:none;
            border-color:#1c359d;
            box-shadow:0 0 10px rgba(28,53,157,.15);
        }

        .form-actions{
            display:flex;
            justify-content:center;
            gap:15px;
            margin-top:20px;
        }

        .btn-save{
            background:#1c359d;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:10px;
            cursor:pointer;
            font-weight:600;
        }

        .btn-save:hover{
            background:#142778;
        }

        .btn-reset{
            background:#dc3545;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:10px;
            cursor:pointer;
            font-weight:600;
        }

        .btn-reset:hover{
            background:#b52a37;
        }

        .card-report{
            background:#fff;
            border-radius:15px;
            padding:25px;
            margin-top:25px;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
            border-top:5px solid #1c359d;
        }

        .card-report h3{
            text-align:center;
            color:#1c359d;
            margin-bottom:20px;
        }

        .table-responsive{
            overflow-x:auto;
        }

        .report-table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        .report-table thead tr{
            background:#1c359d;
            color:white;
        }

        .report-table th,
        .report-table td{
            border:1px solid #ddd;
            padding:12px;
        }

        .report-table th{
            text-align:center;
        }

        .report-table tbody tr:nth-child(even){
            background:#f8f9fc;
        }

        .report-table tbody tr:hover{
            background:#eef3ff;
        }

        .badge-gold{
            background:#ffc107;
            color:#000;
            padding:6px 12px;
            border-radius:6px;
            font-weight:600;
        }

        .badge-success{
            background:#28a745;
            color:white;
            padding:6px 12px;
            border-radius:6px;
            font-weight:600;
        }

        .badge-excellent{
    background:#6f42c1;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    font-weight:600;
}

.badge-tresbien{
    background:#198754;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    font-weight:600;
}

.badge-bien{
    background:#0d6efd;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    font-weight:600;
}

.badge-assezbien{
    background:#20c997;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    font-weight:600;
}

.badge-passable{
    background:#ffc107;
    color:#000;
    padding:6px 12px;
    border-radius:6px;
    font-weight:600;
}

.badge-insuffisant{
    background:#dc3545;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    font-weight:600;
}

        @media(max-width:768px){

            .form-row{
                grid-template-columns:1fr;
            }

            .form-actions{
                flex-direction:column;
            }

            .btn-save,
            .btn-reset{
                width:100%;
            }
        }

    </style>

</head>

<body>

<div class="navbar">

    <div class="menu-toggle" onclick="toggleMenu()">
        ☰
    </div>

    <div class="logo">
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
    </div>

</div>

@include('partials.sidebarsettings')

<div class="main-content">

    <fieldset
        style="
        border-top:1px solid blue;
        border-bottom:1px solid blue;
        border-left:none;
        border-right:none;
        "
    >

        <legend style="text-align:center;">
            <h4 style="color:blue;">
                <i class="fas fa-trophy"></i>
                Melhores Alunos
            </h4>
        </legend>

        <div class="form-container">

            <form
                action="{{ route('reports.academic.best.students') }}"
                method="GET"
            >

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            <i class="fas fa-layer-group"></i>
                            Nível
                        </label>

                        <select
                            name="niveau"
                            id="niveau"
                            class="form-control"
                        >
                            <option value="">
                                Selecionar nível...
                            </option>

                            @foreach($niveaux ?? [] as $niveau)
                                <option value="{{ $niveau }}">
                                    {{ $niveau }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>
                            <i class="fas fa-users"></i>
                            Turma
                        </label>

                        <select
                            name="classe_id"
                            id="classe_id"
                            class="form-control"
                            disabled
                        >
                            <option value="">
                                Escolha primeiro o nível
                            </option>
                        </select>

                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label>
                            <i class="fas fa-graduation-cap"></i>
                            Ano Lectivo
                        </label>

                        <select
                            name="annee_id"
                            class="form-control"
                        >

                            <option value="">
                                Selecionar Ano
                            </option>

                            @foreach($annees ?? [] as $annee)
                                <option value="{{ $annee->id }}">
                                    {{ $annee->nome }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>
                            <i class="fas fa-calendar-alt"></i>
                            Trimestre
                        </label>

                        <select
                            name="trimestre"
                            class="form-control"
                        >
                            <option value="">Todos</option>
                            <option value="1">1º Trimestre</option>
                            <option value="2">2º Trimestre</option>
                            <option value="3">3º Trimestre</option>
                        </select>

                    </div>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        class="btn-save"
                    >
                        <i class="fas fa-search"></i>
                        Consultar
                    </button>

                    <button
                        type="reset"
                        class="btn-reset"
                    >
                        <i class="fas fa-eraser"></i>
                        Limpar
                    </button>

                </div>

            </form>

        </div>

    </fieldset>

    <div class="card-report">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">

            <h3>
                <i class="fas fa-trophy"></i>
                Ranking dos Melhores Alunos
            </h3>

            <a
                href="{{ route('reports.academic.best.students.pdf') }}"
                class="btn-save"
            >
                <i class="fas fa-file-pdf"></i>
                Exportar PDF
            </a>

        </div>

        <div class="table-responsive">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Aluno</th>
                        <th>Turma</th>
                        <th>Média Geral</th>
                        <th>Classificação</th>
                    </tr>

                </thead>

                <tbody>

                    @php
                        $contador = 1;
                    @endphp

                    @forelse($resultados ?? [] as $item)

                        <tr>

                            <td style="text-align:center;">
                                {{ $contador++ }}
                            </td>

                            <td style="text-align:center;">
                                {{ $item->aluno }}
                            </td>

                            <td style="text-align:center;">
                                {{ $item->classe }}
                            </td>

                            <td
                                style="
                                text-align:center;
                                font-weight:bold;
                                "
                            >
                                {{ number_format($item->media,2) }}
                            </td>

                            <td style="text-align:center;">

                               @if($item->media >= 18)

                                <span class="badge-excellent">
                                    Excellent
                                </span>

                                @elseif($item->media >= 16)

                                <span class="badge-tresbien">
                                    Très Bien
                                </span>

                                @elseif($item->media >= 14)

                                <span class="badge-bien">
                                    Bien
                                </span>

                                @elseif($item->media >= 12)

                                <span class="badge-assezbien">
                                    Assez Bien
                                </span>

                                @elseif($item->media >= 10)

                                <span class="badge-passable">
                                    Passable
                                </span>

                                @else

                                <span class="badge-insuffisant">
                                    Insuffisant
                                </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                style="
                                text-align:center;
                                padding:20px;
                                "
                            >
                                Nenhum resultado encontrado.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>