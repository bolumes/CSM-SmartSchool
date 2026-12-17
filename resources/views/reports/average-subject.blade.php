<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool - Rapport Académique</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <style>

    body{
        background:#f4f6fb;
    }

    /* ==================================================
       CARD SUPERIOR
    ================================================== */

    fieldset{
        background:#fff;
        padding:20px;
        border-radius:15px;
        box-shadow:0 4px 20px rgba(0,0,0,.08);
        max-width:1100px;
        margin:20px auto;
    }

    legend{
        padding:0 15px;
    }

    /* ==================================================
       FORMULÁRIO
    ================================================== */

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
        font-size:14px;
    }

    .form-group label i{
        margin-right:6px;
    }

    .form-control{
        width:100%;
        padding:12px 15px;
        border:1px solid #d7dce5;
        border-radius:10px;
        background:#fafbff;
        font-size:14px;
        transition:.3s;
    }

    .form-control:hover{
        border-color:#1c359d;
    }

    .form-control:focus{
        outline:none;
        border-color:#1c359d;
        box-shadow:0 0 10px rgba(28,53,157,.15);
        background:#fff;
    }

    .form-control:disabled{
        background:#f1f1f1;
        cursor:not-allowed;
    }

    /* ==================================================
       BOTÕES
    ================================================== */

    .form-actions{
        display:flex;
        justify-content:center;
        gap:15px;
        margin-top:15px;
    }

    .btn-save{
        background:#1c359d;
        color:#fff;
        border:none;
        padding:12px 25px;
        border-radius:10px;
        font-weight:600;
        cursor:pointer;
        transition:.3s;
    }

    .btn-save:hover{
        background:#142778;
        transform:translateY(-2px);
    }

    .btn-reset{
        background:#dc3545;
        color:#fff;
        border:none;
        padding:12px 25px;
        border-radius:10px;
        font-weight:600;
        cursor:pointer;
        transition:.3s;
    }

    .btn-reset:hover{
        background:#b52a37;
        transform:translateY(-2px);
    }

    /* ==================================================
       CARD RESULTADOS
    ================================================== */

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
        font-weight:700;
        margin-bottom:20px;
    }

    /* ==================================================
       TABELA
    ================================================== */

    .table-responsive{
        overflow-x:auto;
    }

    .report-table{
        width:100%;
        border-collapse:collapse;
        background:#fff;
    }

    .report-table thead tr{
        background:#1c359d;
        color:white;
    }

    .report-table th{
        padding:12px;
        border:1px solid #ddd;
        text-align:center;
    }

    .report-table td{
        padding:12px;
        border:1px solid #ddd;
    }

    .report-table tbody tr:nth-child(even){
        background:#f8f9fc;
    }

    .report-table tbody tr:hover{
        background:#eef3ff;
    }

    /* ==================================================
       BADGES
    ================================================== */

    .badge-success{
        background:#28a745;
        color:white;
        padding:6px 12px;
        border-radius:6px;
        font-size:13px;
        font-weight:600;
    }

    .badge-danger{
        background:#dc3545;
        color:white;
        padding:6px 12px;
        border-radius:6px;
        font-size:13px;
        font-weight:600;
    }

    /* ==================================================
       IMAGEM
    ================================================== */

    .report-image{
        height:60px;
        margin-bottom:10px;
    }

    /* ==================================================
       RESPONSIVO
    ================================================== */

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

        .card-report{
            padding:15px;
        }
    }

</style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">

        <div class="menu-toggle" onclick="toggleMenu()">
            ☰
        </div>

        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
        </div>

    </div>

    <!-- SIDEBAR -->
    @include('partials.sidebarsettings')

    <div class="main-content">

        <fieldset style="
            border-top:1px solid blue;
            border-bottom:1px solid blue;
            border-left:none;
            border-right:none;
        ">

            <legend style="text-align:center;">

                <h4 style="color:blue;">

                    <i class="fas fa-school"></i>

                    Média por Disciplina

                </h4>

            </legend>

            <div class="form-container">

<form action="{{ route('reports.academic.average.subject') }}" method="GET">

    <div class="form-row">

        <div class="form-group">
            <label>
                <i class="fas fa-layer-group"></i>
                Nível
            </label>

            <select name="niveau"
                    id="niveau"
                    class="form-control">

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

            <select name="classe_id"
                    id="classe_id"
                    class="form-control"
                    disabled>

                <option value="">
                    Escolha primeiro o nível
                </option>

            </select>
        </div>

    </div>

    <div class="form-row">

        <div class="form-group">

            <label>
                <i class="fas fa-book"></i>
                Disciplina
            </label>

            <select name="matiere_id"
                    id="matiere_id"
                    class="form-control"
                    disabled>

                <option value="">
                    Escolha primeiro o nível
                </option>

            </select>

        </div>

        <div class="form-group">

            <label>
                <i class="fas fa-calendar-alt"></i>
                Trimestre
            </label>

            <select name="trimestre"
                    class="form-control">

                <option value="">Todos</option>
                <option value="1">1º Trimestre</option>
                <option value="2">2º Trimestre</option>
                <option value="3">3º Trimestre</option>

            </select>

        </div>

    </div>

    <div class="form-row">

        <div class="form-group">

            <label>
                <i class="fas fa-graduation-cap"></i>
                Ano Lectivo
            </label>

            <select name="annee_id"
                    class="form-control">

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
                <i class="fas fa-chart-line"></i>
                Estatística
            </label>

            <input type="text"
                   class="form-control"
                   value="Média por Disciplina"
                   readonly>

        </div>

    </div>

    <div class="form-actions">

        <button type="submit"
                class="btn-save">
            <i class="fas fa-search"></i>
            Consultar
        </button>

        <button type="reset"
                class="btn-reset">
            <i class="fas fa-eraser"></i>
            Limpar
        </button>

    </div>

</form>

</div>

        </fieldset>

        <!-- RELATÓRIOS -->

        <div class="card-report">

            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:20px;
                flex-wrap:wrap;
                gap:10px;
                ">
                <h3 style="margin:0;color:#1c359d;">
                    Resultado da Média por Disciplina
                </h3>

                <a href="{{ route('reports.academic.average.subject.pdf', request()->all()) }}"
                class="btn-save"
                target="_blank">
                    <i class="fas fa-file-pdf"></i>
                    Exportar PDF
                </a>
            </div>

   <div style="overflow-x:auto;">

    <table
        style="
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
            background:white;
        "
    >

        <thead>

            <tr
                style="
                    background:#1c359d;
                    color:white;
                "
            >

                <th style="padding:12px;border:1px solid #ddd;">
                    #
                </th>

                <th style="padding:12px;border:1px solid #ddd;">
                    Classe
                </th>

                <th style="padding:12px;border:1px solid #ddd;">
                    Disciplina
                </th>

                <th style="padding:12px;border:1px solid #ddd;">
                    Aprovados / Total
                </th>

                <th style="padding:12px;border:1px solid #ddd;">
                    Média
                </th>

                <th style="padding:12px;border:1px solid #ddd;">
                    Situação
                </th>

            </tr>

        </thead>

        <tbody>

            @php
                $contador = 1;
            @endphp

            @forelse($resultados ?? [] as $item)

                <tr>

                    <td
                        style="
                            padding:10px;
                            border:1px solid #ddd;
                            text-align:center;
                        "
                    >
                        {{ $contador++ }}
                    </td>

                    <td 
                        style="
                            padding:10px;
                            border:1px solid #ddd;
                            text-align:center;
                        "
                    >
                        {{ $item->classe }}
                    </td>

                    <td 
                        style="
                            padding:10px;
                            border:1px solid #ddd;
                            text-align:center;
                        "
                    >
                        {{ $item->disciplina }}
                    </td>

                    <td
                        style="
                            padding:10px;
                            border:1px solid #ddd;
                            text-align:center;
                        "
                    >
                        {{ $item->aprovados }}/{{ $item->total_notas }}
                    </td>

                    <td
                        style="
                            padding:10px;
                            border:1px solid #ddd;
                            text-align:center;
                            font-weight:bold;
                        "
                    >
                        {{ number_format($item->media, 2) }}
                    </td>

                    <td
                        style="
                            padding:10px;
                            border:1px solid #ddd;
                            text-align:center;
                        "
                    >

                        @if($item->media >= 10)

                            <span
                                style="
                                    background:#28a745;
                                    color:white;
                                    padding:5px 10px;
                                    border-radius:5px;
                                "
                            >
                                Aprovado
                            </span>

                        @else

                            <span
                                style="
                                    background:#dc3545;
                                    color:white;
                                    padding:5px 10px;
                                    border-radius:5px;
                                "
                            >
                                Em Risco
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="5"
                        style="
                            padding:20px;
                            text-align:center;
                            border:1px solid #ddd;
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

   <script>

    /*
    |--------------------------------------------------------------------------
    | MENU LATERAL
    |--------------------------------------------------------------------------
    */

    function toggleMenu() {

        const sidebar =
            document.getElementById("sidebar");

        const overlay =
            document.getElementById("overlay");

        if (sidebar) {
            sidebar.classList.toggle("open");
        }

        if (overlay) {
            overlay.classList.toggle("active");
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMENUS
    |--------------------------------------------------------------------------
    */

    function toggleSubmenu(element) {

        if (!element) {
            return;
        }

        element.classList.toggle("open");

        const submenu =
            element.nextElementSibling;

        if (submenu) {

            submenu.style.display =
                submenu.style.display === "flex"
                    ? "none"
                    : "flex";
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX
    |--------------------------------------------------------------------------
    */

    async function fetchJson(url)
    {
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            throw new Error(
                'Erro HTTP: ' + response.status
            );
        }

        return response.json();
    }

    /*
    |--------------------------------------------------------------------------
    | DOM READY
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        "DOMContentLoaded",
        function () {

            const overlay =
                document.getElementById("overlay");

            const sidebar =
                document.getElementById("sidebar");

            const niveauSelect =
                document.getElementById("niveau");

            const classeSelect =
                document.getElementById("classe_id");

            const matiereSelect =
                document.getElementById("matiere_id");

            /*
            |--------------------------------------------------------------------------
            | FECHAR SIDEBAR
            |--------------------------------------------------------------------------
            */

            if (overlay && sidebar) {

                overlay.addEventListener(
                    "click",
                    function () {

                        sidebar.classList.remove("open");
                        overlay.classList.remove("active");

                    }
                );

            }

            /*
            |--------------------------------------------------------------------------
            | CARREGAR TURMAS
            |--------------------------------------------------------------------------
            */

            async function loadClasses(niveau)
            {
                classeSelect.disabled = true;

                classeSelect.innerHTML =
                    '<option value="">A carregar turmas...</option>';

                if (!niveau)
                {
                    classeSelect.innerHTML =
                        '<option value="">Escolha primeiro o nível</option>';

                    return;
                }

                try {

                    const data = await fetchJson(
                        '/reports/classes-by-niveau/' +
                        encodeURIComponent(niveau)
                    );

                    classeSelect.innerHTML =
                        '<option value="">Todas as Turmas</option>';

                    if (data.length === 0)
                    {
                        classeSelect.innerHTML =
                            '<option value="">Nenhuma turma encontrada</option>';

                        return;
                    }

                    data.forEach(function (classe) {

                        classeSelect.innerHTML += `
                            <option value="${classe.id}">
                                ${
                                    classe.code ??
                                    classe.nom ??
                                    classe.name ??
                                    'Turma'
                                }
                            </option>
                        `;

                    });

                    classeSelect.disabled = false;

                }
                catch (error)
                {
                    console.error(error);

                    classeSelect.innerHTML =
                        '<option value="">Erro ao carregar turmas</option>';
                }
            }

            /*
            |--------------------------------------------------------------------------
            | CARREGAR DISCIPLINAS
            |--------------------------------------------------------------------------
            */

            async function loadMatieres(niveau)
            {
                matiereSelect.disabled = true;

                matiereSelect.innerHTML =
                    '<option value="">A carregar disciplinas...</option>';

                if (!niveau)
                {
                    matiereSelect.innerHTML =
                        '<option value="">Escolha primeiro o nível</option>';

                    return;
                }

                try {

                    const data = await fetchJson(
                        '/reports/matieres-by-niveau/' +
                        encodeURIComponent(niveau)
                    );

                    matiereSelect.innerHTML =
                        '<option value="">Todas as Disciplinas</option>';

                    if (data.length === 0)
                    {
                        matiereSelect.innerHTML =
                            '<option value="">Nenhuma disciplina encontrada</option>';

                        return;
                    }

                    data.forEach(function (matiere) {

                        matiereSelect.innerHTML += `
                            <option value="${matiere.id}">
                                ${
                                    matiere.code ??
                                    matiere.nom ??
                                    matiere.name ??
                                    'Disciplina'
                                }
                            </option>
                        `;

                    });

                    matiereSelect.disabled = false;

                }
                catch (error)
                {
                    console.error(error);

                    matiereSelect.innerHTML =
                        '<option value="">Erro ao carregar disciplinas</option>';
                }
            }

            /*
            |--------------------------------------------------------------------------
            | EVENTO NÍVEL
            |--------------------------------------------------------------------------
            */

            if (niveauSelect)
            {
                niveauSelect.addEventListener(
                    "change",
                    async function () {

                        const niveau =
                            this.value;

                        await Promise.all([
                            loadClasses(niveau),
                            loadMatieres(niveau)
                        ]);

                    }
                );
            }

        }
    );

</script>
</body>
</html>