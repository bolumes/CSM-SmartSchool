<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool - Comparação de Assiduidade</title>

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
            text-decoration:none;
        }

        .btn-save:hover{
            background:#142778;
            color:white;
        }

        .btn-cancel{
            background:#dc3545;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:10px;
            cursor:pointer;
            font-weight:600;
            text-decoration:none;
        }

        .btn-cancel:hover{
            background:#b52a37;
            color:white;
        }

        /* Card resultado */
        .card-report{
            background:#fff;
            border-radius:15px;
            padding:25px;
            margin-top:25px;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
            border-top:5px solid #1c359d;
            max-width:1100px;
            margin-left:auto;
            margin-right:auto;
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

        .summary{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:15px;
            margin:20px 0;
        }

        .summary-card{
            padding:18px;
            border-radius:10px;
            text-align:center;
            background:#f8f9fc;
            border-left:5px solid #1c359d;
        }

        .summary-card h3{
            color:#1c359d;
            margin-bottom:10px;
        }

        .summary-card p{
            font-size:22px;
            font-weight:bold;
        }

        .summary-card.presencas{
            border-left-color:#28a745;
        }

        .summary-card.faltas{
            border-left-color:#dc3545;
        }

        .badge-presenca{
            background:#28a745;
            color:#fff;
            padding:6px 12px;
            border-radius:6px;
            font-weight:600;
        }

        .badge-falta{
            background:#dc3545;
            color:#fff;
            padding:6px 12px;
            border-radius:6px;
            font-weight:600;
        }

        .badge-total{
            background:#1c359d;
            color:#fff;
            padding:6px 12px;
            border-radius:6px;
            font-weight:600;
        }

        .progress-container{
            width:100%;
            background:#eee;
            border-radius:10px;
            height:10px;
            overflow:hidden;
            margin-top:5px;
        }

        .progress-presenca{
            background:#28a745;
            height:100%;
        }

        .progress-falta{
            background:#dc3545;
            height:100%;
        }

        @media(max-width:768px){

            .form-row{
                grid-template-columns:1fr;
            }

            .summary{
                grid-template-columns:1fr;
            }

            .form-actions{
                flex-direction:column;
            }

            .btn-save,
            .btn-cancel{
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
                <i class="fas fa-chart-bar"></i>
                ASSIDUIDADE POR TURMAS
            </h4>
        </legend>

        <div class="form-container">

            <form action="{{ route('reports.attendance.class') }}" method="GET">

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
                                Todos os níveis
                            </option>

                            @foreach($niveaux as $niveau)
                                <option
                                    value="{{ $niveau }}"
                                    {{ request('niveau') == $niveau ? 'selected' : '' }}
                                >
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
                            {{ request('niveau') ? '' : 'disabled' }}
                        >

                            <option value="">
                                Todas as turmas
                            </option>

                            @foreach($classes as $classe)
                                <option
                                    value="{{ $classe->id }}"
                                    {{ request('classe_id') == $classe->id ? 'selected' : '' }}
                                >
                                    {{ $classe->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="form-row">
                    <div class="form-group">

                        <label>
                            <i class="fas fa-calendar-alt"></i>
                            Semestre
                        </label>

                        <select
                            name="semestre"
                            class="form-control"
                        >

                            <option value="">
                                Todos os semestres
                            </option>

                            <option
                                value="1"
                                {{ request('semestre') == '1' ? 'selected' : '' }}
                            >
                                1º Semestre
                            </option>

                            <option
                                value="2"
                                {{ request('semestre') == '2' ? 'selected' : '' }}
                            >
                                2º Semestre
                            </option>

                        </select>

                    </div>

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
                                Todos os anos lectivos
                            </option>

                            @foreach($annees as $annee)

                                <option
                                    value="{{ $annee->id }}"
                                    {{ request('annee_id') == $annee->id ? 'selected' : '' }}
                                >
                                    {{ $annee->nome }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        class="btn-save"
                    >
                        <i class="fas fa-search"></i>
                        Gerar Relatório
                    </button>

                    <a
                        href="{{ route('reports.attendance.class') }}"
                        class="btn-cancel"
                    >
                        <i class="fas fa-eraser"></i>
                        Limpar
                    </a>

                </div>

            </form>

        </div>

    </fieldset>

    @php

        $totalRegistos = $turmas->sum('total_registos');
        $totalPresencas = $turmas->sum('total_presencas');
        $totalFaltas = $turmas->sum('total_faltas');

    @endphp

    <div class="card-report">

        <h3>
            <i class="fas fa-chart-pie"></i>
            Resultado da Assiduidade
        </h3>

         <h4>
        <a href="{{ route('reports.attendance.class.pdf', request()->query()) }}"
        class="btn btn-danger"
        target="_blank">
            <i class="fas fa-file-pdf"></i>
            Descarregar PDF
        </a>
        </h4>
        
        <div class="summary">

            <div class="summary-card">

                <h3>
                    <i class="fas fa-clipboard-list"></i>
                    Registos
                </h3>

                <p>{{ $totalRegistos }}</p>

            </div>

            <div class="summary-card presencas">

                <h3>
                    <i class="fas fa-user-check"></i>
                    Presenças
                </h3>

                <p>{{ $totalPresencas }}</p>

            </div>

            <div class="summary-card faltas">

                <h3>
                    <i class="fas fa-user-times"></i>
                    Faltas
                </h3>

                <p>{{ $totalFaltas }}</p>

            </div>

        </div>

        <div class="table-responsive">

            <table class="report-table">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Turma</th>
                        <th>Total de Registos</th>
                        <th>Total de Presenças</th>
                        <th>Total de Faltas</th>
                        <th>% Presenças</th>
                        <th>% Faltas</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($turmas as $index => $turma)

                        @php

                            $percentPresencas =
                                $turma->total_registos > 0
                                ? ($turma->total_presencas / $turma->total_registos) * 100
                                : 0;

                            $percentFaltas =
                                $turma->total_registos > 0
                                ? ($turma->total_faltas / $turma->total_registos) * 100
                                : 0;

                        @endphp

                        <tr>

                            <td style="text-align:center;">
                                {{ $index + 1 }}
                            </td>

                            <td style="text-align:center;">
                                <strong>{{ $turma->turma }}</strong>
                            </td>

                            <td style="text-align:center;">
                                <span class="badge-total">
                                    {{ $turma->total_registos }}
                                </span>
                            </td>

                            <td style="text-align:center;">
                                <span class="badge-presenca">
                                    {{ $turma->total_presencas }}
                                </span>
                            </td>

                            <td style="text-align:center;">
                                <span class="badge-falta">
                                    {{ $turma->total_faltas }}
                                </span>
                            </td>

                            <td>

                                <strong>
                                    {{ number_format($percentPresencas,2) }}%
                                </strong>

                                <div class="progress-container">

                                    <div
                                        class="progress-presenca"
                                        style="width: {{ min($percentPresencas,100) }}%;"
                                    ></div>

                                </div>

                            </td>

                            <td>

                                <strong>
                                    {{ number_format($percentFaltas,2) }}%
                                </strong>

                                <div class="progress-container">

                                    <div
                                        class="progress-falta"
                                        style="width: {{ min($percentFaltas,100) }}%;"
                                    ></div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                style="
                                    text-align:center;
                                    padding:20px;
                                "
                            >
                                Nenhum registo de assiduidade encontrado.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div
            style="
                text-align:center;
                margin-top:20px;
            "
        >

            <a
                href="{{ route('reports.attendance.assidIndex') }}"
                class="btn-save"
            >
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const nivel = document.getElementById('niveau');
    const turma = document.getElementById('classe_id');

    if(nivel){

        nivel.addEventListener('change', function () {

            const valor = this.value;

            turma.innerHTML =
                '<option value="">Todas as turmas</option>';

            turma.disabled = true;

            if(!valor){
                return;
            }

            const url =
                "{{ route('reports.classes.by.niveau', ['level' => '__LEVEL__']) }}"
                .replace('__LEVEL__', encodeURIComponent(valor));

            fetch(url)
            .then(response => response.json())
            .then(classes => {

                classes.forEach(classe => {

                    const option =
                        document.createElement('option');

                    option.value =
                        classe.id;

                    option.textContent =
                        classe.name;

                    turma.appendChild(option);

                });

                turma.disabled = false;

            })
            .catch(error => {

                console.error(
                    'Erro ao carregar turmas:',
                    error
                );

            });

        });

    }

});

function toggleMenu()
{
    const sidebar =
        document.getElementById('sidebar');

    const overlay =
        document.getElementById('overlay');

    if(sidebar){
        sidebar.classList.toggle('open');
    }

    if(overlay){
        overlay.classList.toggle('active');
    }
}

</script>

</body>
</html>