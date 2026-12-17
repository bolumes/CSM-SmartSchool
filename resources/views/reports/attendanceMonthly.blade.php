<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool - Assiduidade Mensal</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <style>

        body {
            background: #f4f6fb;
        }

        /* FORMULÁRIO */

        fieldset {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            max-width: 1100px;
            margin: 20px auto;
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            color: #1c359d;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d7dce5;
            border-radius: 10px;
            background: #fafbff;
        }

        .form-control:focus {
            outline: none;
            border-color: #1c359d;
            box-shadow: 0 0 10px rgba(28,53,157,.15);
        }

        .form-control:disabled {
            background: #e9ecef;
            cursor: not-allowed;
        }

        /* BOTÕES */

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-save,
        .btn-cancel {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            border: none;
        }

        .btn-save {
            background: #1c359d;
            color: white;
        }

        .btn-save:hover {
            background: #142778;
            color: white;
        }

        .btn-cancel {
            background: #dc3545;
            color: white;
        }

        .btn-cancel:hover {
            background: #b52a37;
            color: white;
        }

        /* CARD DO RELATÓRIO */

        .card-report {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            margin: 25px auto;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
            border-top: 5px solid #1c359d;
            max-width: 1100px;
        }

        .card-report h3 {
            text-align: center;
            color: #1c359d;
            margin-bottom: 20px;
        }

        /* RESUMO */

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .summary-card {
            padding: 18px;
            border-radius: 10px;
            text-align: center;
            background: #f8f9fc;
            border-left: 5px solid #1c359d;
        }

        .summary-card h3 {
            color: #1c359d;
            margin-bottom: 10px;
        }

        .summary-card p {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
        }

        .summary-card.presencas {
            border-left-color: #28a745;
        }

        .summary-card.faltas {
            border-left-color: #dc3545;
        }

        /* TABELA */

        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .report-table thead tr {
            background: #1c359d;
            color: white;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #ddd;
            padding: 12px;
        }

        .report-table th {
            text-align: center;
            white-space: nowrap;
        }

        .report-table td {
            text-align: center;
        }

        .report-table tbody tr:nth-child(even) {
            background: #f8f9fc;
        }

        .report-table tbody tr:hover {
            background: #eef3ff;
        }

        .report-table tfoot tr {
            background: #f0f2f8;
            font-weight: bold;
        }

        /* BADGES */

        .badge-presenca {
            background: #28a745;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-falta {
            background: #dc3545;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-total {
            background: #1c359d;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
        }

        /* BARRAS DE PROGRESSO */

        .progress-container {
            width: 100%;
            background: #eee;
            border-radius: 10px;
            height: 10px;
            overflow: hidden;
            margin-top: 5px;
        }

        .progress-presenca {
            background: #28a745;
            height: 100%;
        }

        .progress-falta {
            background: #dc3545;
            height: 100%;
        }

        /* BOTÃO VOLTAR */

        .btn-report {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 10px;
            background: #1c359d;
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-report:hover {
            background: #142778;
            color: white;
        }

        .text-center {
            text-align: center;
        }

        .empty-message {
            text-align: center;
            padding: 20px !important;
            color: #777;
        }

        /* RESPONSIVIDADE */

        @media(max-width: 768px) {

            .form-row {
                grid-template-columns: 1fr;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-save,
            .btn-cancel {
                width: 100%;
            }

            .card-report {
                padding: 15px;
            }

            .report-table th,
            .report-table td {
                padding: 9px;
                font-size: 13px;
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

    {{-- FILTROS DO RELATÓRIO --}}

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

                <i class="fas fa-calendar-alt"></i>

                RELATÓRIO MENSAL DE ASSIDUIDADE

            </h4>

        </legend>

        <div class="form-container">

            <form action="{{ route('reports.attendance.monthly') }}" method="GET">

                {{-- PRIMEIRA LINHA --}}

                <div class="form-row">

                    <div class="form-group">

                        <label for="niveau">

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

                        <label for="classe_id">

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

                {{-- SEGUNDA LINHA --}}

                <div class="form-row">

                    <div class="form-group">

                        <label for="semestre">

                            <i class="fas fa-calendar-week"></i>

                            Semestre

                        </label>

                        <select
                            name="semestre"
                            id="semestre"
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

                        <label for="annee_id">

                            <i class="fas fa-graduation-cap"></i>

                            Ano Lectivo

                        </label>

                        <select
                            name="annee_id"
                            id="annee_id"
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

                {{-- BOTÕES --}}

                <div class="form-actions">

                    <button
                        type="submit"
                        class="btn-save"
                    >

                        <i class="fas fa-search"></i>

                        Gerar Relatório

                    </button>

                    <a
                        href="{{ route('reports.attendance.monthly') }}"
                        class="btn-cancel"
                    >

                        <i class="fas fa-eraser"></i>

                        Limpar

                    </a>

                </div>

            </form>

        </div>

    </fieldset>

    {{-- CÁLCULOS DO RELATÓRIO --}}

    @php

        $totalRegistos = $mensal->sum('total_registos');

        $totalPresencas = $mensal->sum('total_presencas');

        $totalFaltas = $mensal->sum('total_faltas');

        $meses = [
            1 => 'Janeiro',
            2 => 'Fevereiro',
            3 => 'Março',
            4 => 'Abril',
            5 => 'Maio',
            6 => 'Junho',
            7 => 'Julho',
            8 => 'Agosto',
            9 => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro',
        ];

        $percentTotalPresencas = $totalRegistos > 0
            ? ($totalPresencas / $totalRegistos) * 100
            : 0;

        $percentTotalFaltas = $totalRegistos > 0
            ? ($totalFaltas / $totalRegistos) * 100
            : 0;

    @endphp

    {{-- RESULTADO DO RELATÓRIO --}}

    <div class="card-report">

        <h3>

            <i class="fas fa-chart-pie"></i>

            EVOLUÇÃO MENSAL DA ASSIDUIDADE

        </h3>

        {{-- CARTÕES DE RESUMO --}}

        <div class="summary">

            <div class="summary-card">

                <h3>

                    <i class="fas fa-clipboard-list"></i>

                    Registos

                </h3>

                <p>
                    {{ $totalRegistos }}
                </p>

            </div>

            <div class="summary-card presencas">

                <h3>

                    <i class="fas fa-user-check"></i>

                    Presenças

                </h3>

                <p>
                    {{ $totalPresencas }}
                </p>

            </div>

            <div class="summary-card faltas">

                <h3>

                    <i class="fas fa-user-times"></i>

                    Faltas

                </h3>

                <p>
                    {{ $totalFaltas }}
                </p>

            </div>

        </div>

        {{-- TABELA MENSAL --}}

        <div class="table-responsive">

            <table class="report-table">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Mês</th>

                        <th>Ano</th>

                        <th>Total de Registos</th>

                        <th>Total de Presenças</th>

                        <th>Total de Faltas</th>

                        <th>% Presenças</th>

                        <th>% Faltas</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($mensal as $index => $registo)

                        @php

                            $percentPresencas = $registo->total_registos > 0

                                ? ($registo->total_presencas / $registo->total_registos) * 100

                                : 0;

                            $percentFaltas = $registo->total_registos > 0

                                ? ($registo->total_faltas / $registo->total_registos) * 100

                                : 0;

                        @endphp

                        <tr>

                            <td>
                                {{ $index + 1 }}
                            </td>

                            <td>

                                <strong>

                                    {{ $meses[(int) $registo->mes] ?? $registo->mes }}

                                </strong>

                            </td>

                            <td>
                                {{ $registo->ano }}
                            </td>

                            <td>

                                <span class="badge-total">

                                    {{ $registo->total_registos }}

                                </span>

                            </td>

                            <td>

                                <span class="badge-presenca">

                                    {{ $registo->total_presencas }}

                                </span>

                            </td>

                            <td>

                                <span class="badge-falta">

                                    {{ $registo->total_faltas }}

                                </span>

                            </td>

                            {{-- PERCENTAGEM DE PRESENÇAS --}}

                            <td>

                                <strong>

                                    {{ number_format($percentPresencas, 2, ',', '.') }}%

                                </strong>

                                <div class="progress-container">

                                    <div
                                        class="progress-presenca"
                                        style="width: {{ min($percentPresencas, 100) }}%;"
                                    ></div>

                                </div>

                            </td>

                            {{-- PERCENTAGEM DE FALTAS --}}

                            <td>

                                <strong>

                                    {{ number_format($percentFaltas, 2, ',', '.') }}%

                                </strong>

                                <div class="progress-container">

                                    <div
                                        class="progress-falta"
                                        style="width: {{ min($percentFaltas, 100) }}%;"
                                    ></div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="empty-message">

                                <i class="fas fa-info-circle"></i>

                                Nenhum registo de assiduidade encontrado.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

                {{-- TOTAL GERAL --}}

                @if($mensal->isNotEmpty())

                    <tfoot>

                        <tr>

                            <td colspan="3">
                                TOTAL GERAL
                            </td>

                            <td>

                                <span class="badge-total">

                                    {{ $totalRegistos }}

                                </span>

                            </td>

                            <td>

                                <span class="badge-presenca">

                                    {{ $totalPresencas }}

                                </span>

                            </td>

                            <td>

                                <span class="badge-falta">

                                    {{ $totalFaltas }}

                                </span>

                            </td>

                            <td>

                                {{ number_format($percentTotalPresencas, 2, ',', '.') }}%

                            </td>

                            <td>

                                {{ number_format($percentTotalFaltas, 2, ',', '.') }}%

                            </td>

                        </tr>

                    </tfoot>

                @endif

            </table>

        </div>

        {{-- BOTÃO VOLTAR --}}

        <div style="text-align:center; margin-top:20px;">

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

{{-- JAVASCRIPT --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const nivel = document.getElementById('niveau');

    const turma = document.getElementById('classe_id');

    if (nivel && turma) {

        nivel.addEventListener('change', function () {

            const valor = this.value;

            turma.innerHTML =
                '<option value="">Todas as turmas</option>';

            turma.disabled = true;

            if (!valor) {
                return;
            }

            const url =
                "{{ route('reports.classes.by.niveau', ['level' => '__LEVEL__']) }}"
                .replace('__LEVEL__', encodeURIComponent(valor));

            fetch(url)

                .then(response => {

                    if (!response.ok) {
                        throw new Error('Erro ao carregar turmas.');
                    }

                    return response.json();

                })

                .then(classes => {

                    classes.forEach(classe => {

                        const option = document.createElement('option');

                        option.value = classe.id;

                        option.textContent = classe.name;

                        turma.appendChild(option);

                    });

                    turma.disabled = false;

                })

                .catch(error => {

                    console.error(
                        'Erro ao carregar turmas:',
                        error
                    );

                    turma.disabled = false;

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

    if (sidebar) {

        sidebar.classList.toggle('open');

    }

    if (overlay) {

        overlay.classList.toggle('active');

    }

}

</script>

</body>

</html>
