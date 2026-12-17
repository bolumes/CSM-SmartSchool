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

    /* ===============================
       FIELDSET
    =============================== */

    fieldset{
        background:#fff;
        padding:20px;
        border-radius:15px;
        box-shadow:0 4px 20px rgba(0,0,0,.08);

        max-width:1200px;
        margin:20px auto;
    }

    legend{
        padding:0 15px;
    }

    /* ===============================
       FORMULÁRIO
    =============================== */

    .form-container{
        background:#fff;
        border-radius:15px;
        padding:25px;
        max-width:900px;
        margin:0 auto;
    }

    .form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-bottom:20px;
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
        color:#1c359d;
    }

    .form-control{
        width:100%;
        padding:12px 15px;
        border:1px solid #d7dce5;
        border-radius:10px;
        background:#fafbff;
        font-size:14px;
        transition:all .3s ease;
    }

    .form-control:hover{
        border-color:#1c359d;
    }

    .form-control:focus{
        outline:none;
        border-color:#1c359d;
        background:#fff;
        box-shadow:0 0 10px rgba(28,53,157,.15);
    }

    .form-control:disabled{
        background:#f1f1f1;
        cursor:not-allowed;
    }

    /* ===============================
       BOTÕES
    =============================== */

    .form-actions{
        display:flex;
        justify-content:center;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-top:25px;
    }

    .btn-save{
        background:#1c359d;
        color:#fff;
        border:none;
        padding:12px 30px;
        border-radius:10px;
        cursor:pointer;
        font-weight:600;
        transition:.3s;
    }

    .btn-save:hover{
        background:#142778;
        transform:translateY(-2px);
    }

    .btn-cancel{
        background:#dc3545;
        color:#fff;
        border:none;
        padding:12px 30px;
        border-radius:10px;
        cursor:pointer;
        font-weight:600;
        transition:.3s;
    }

    .btn-cancel:hover{
        background:#bb2d3b;
        transform:translateY(-2px);
    }

    /* ===============================
       CARDS DE RELATÓRIOS
    =============================== */

    .dashboard-cards{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(170px,1fr));
        gap:25px;
        margin-top:35px;
    }

    .card-report{
        background:#fff;
        border-radius:15px;
        padding:30px 20px;
        text-align:center;
        box-shadow:0 4px 15px rgba(0,0,0,.08);
        transition:all .3s ease;
        border-top:5px solid #1c359d;
        position:relative;
        overflow:hidden;
    }

    .card-report:hover{
        transform:translateY(-8px);
        box-shadow:0 8px 25px rgba(0,0,0,.12);
    }

    .card-report i{
        font-size:45px;
        color:#1c359d;
        margin-bottom:15px;
    }

    .card-report h3{
        color:#1c359d;
        margin-bottom:10px;
        font-size:20px;
        font-weight:700;
    }

    .card-report p{
        color:#666;
        font-size:14px;
        line-height:1.6;
        min-height:60px;
    }

    /* ===============================
       BOTÃO DOS CARDS
    =============================== */

    .btn-report{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        text-decoration:none;
        margin-top:15px;
        padding:12px 20px;
        border-radius:10px;
        background:#1c359d;
        color:#fff;
        font-weight:600;
        transition:.3s;
    }

    .btn-report:hover{
        background:#142778;
        transform:translateY(-2px);
        color:white;
    }

    /* ===============================
       IMAGEM CENTRAL
    =============================== */

    .report-image{
        height:90px;
        margin-bottom:15px;
    }

    /* ===============================
       TÍTULO PRINCIPAL
    =============================== */

    .page-title{
        color:#1c359d;
        text-align:center;
        font-weight:700;
        margin-bottom:10px;
    }

    .page-subtitle{
        text-align:center;
        color:#6c757d;
        margin-bottom:25px;
    }

    /* ===============================
       RESPONSIVO
    =============================== */

    @media(max-width:768px){

        .form-row{
            grid-template-columns:1fr;
        }

        .dashboard-cards{
            grid-template-columns:1fr;
        }

        .form-actions{
            flex-direction:column;
        }

        .btn-save,
        .btn-cancel{
            width:100%;
        }

        .btn-report{
            width:100%;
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

                    <i class="fas fa-chart-bar"></i>

                    RELATÓRIO ACADÉMICO

                </h4>

            </legend>

            <div class="form-container">

<form action="{{ route('reports.academic.index') }}" method="GET">

    {{-- LINHA 1 --}}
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
                <option value="">Selecionar nível...</option>

                @foreach($niveaux as $niveau)
                    <option value="{{ $niveau }}">
                        {{ $niveau }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="classe_id">
                <i class="fas fa-school"></i>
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

    {{-- LINHA 2 --}}
    <div class="form-row">

        <div class="form-group">
            <label for="matiere_id">
                <i class="fas fa-book"></i>
                Disciplina
            </label>

            <select
                name="matiere_id"
                id="matiere_id"
                class="form-control"
                disabled
            >
                <option value="">
                    Escolha primeiro o nível
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="trimestre">
                <i class="fas fa-calendar-alt"></i>
                Trimestre
            </label>

            <select
                name="trimestre"
                id="trimestre"
                class="form-control"
            >
                <option value="">Todos</option>
                <option value="1">1º Trimestre</option>
                <option value="2">2º Trimestre</option>
                <option value="3">3º Trimestre</option>
            </select>
        </div>

    </div>

    {{-- LINHA 3 --}}
    <div class="form-row">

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
                    Selecionar Ano
                </option>

                @foreach($annees as $annee)
                    <option value="{{ $annee->id }}">
                        {{ $annee->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="report_type">
                <i class="fas fa-chart-line"></i>
                Tipo de Relatório
            </label>

            <select
                name="report_type"
                id="report_type"
                class="form-control"
            >
                <option value="">
                    Selecionar relatório
                </option>

                <option value="average_class">
                    Média por Turma
                </option>

                <option value="average_subject">
                    Média por Disciplina
                </option>

                <option value="best_students">
                    Melhores Alunos
                </option>

                <option value="risk_students">
                    Alunos em Risco
                </option>

                <option value="bulletins">
                    Boletins por Turma
                </option>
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

        <button
            type="reset"
            class="btn-cancel"
        >
            <i class="fas fa-eraser"></i>
            Limpar
        </button>

    </div>

</form>

</div>

        </fieldset>

        <!-- RELATÓRIOS -->

        <div class="dashboard-cards">

            <!-- MÉDIA POR TURMA -->

            <div class="card-report">

                <i class="fas fa-school"></i>

                <h3>Média por Turma</h3>

                <p>
                    Consultar a média geral de cada turma.
                </p>

                <a
                    href="{{ route('reports.academic.average.class') }}"
                    class="btn-report"
                >
                    <i class="fas fa-eye"></i>
                    Visualizar
                </a>

            </div>

            <!-- MÉDIA POR DISCIPLINA -->

            <div class="card-report">

                <i class="fas fa-book"></i>

                <h3>Média por Disciplina</h3>

                <p>
                    Consultar o desempenho académico por disciplina.
                </p>

                <a
                    href="{{ route('reports.academic.average.subject') }}"
                    class="btn-report"
                >
                    <i class="fas fa-eye"></i>
                    Visualizar
                </a>

            </div>

            <!-- MELHORES ALUNOS -->

            <div class="card-report">

                <i class="fas fa-trophy"></i>

                <h3>Melhores Alunos</h3>

                <p>
                    Ranking dos alunos com melhor desempenho.
                </p>

                <a
                    href="{{ route('reports.academic.best.students') }}"
                    class="btn-report"
                >
                    <i class="fas fa-eye"></i>
                    Visualizar
                </a>

            </div>

            <!-- ALUNOS EM RISCO -->

            <div class="card-report">

                <i class="fas fa-exclamation-triangle"></i>

                <h3>Alunos em Risco</h3>

                <p>
                    Alunos com média inferior ao mínimo definido.
                </p>

                <a
                    href="{{ route('reports.academic.risk.students') }}"
                    class="btn-report"
                >
                    <i class="fas fa-eye"></i>
                    Visualizar
                </a>

            </div>

            <!-- BOLETINS -->

            <div class="card-report">

                <i class="fas fa-file-pdf"></i>

                <h3>Boletins por Turma</h3>

                <p>
                    Gerar boletins académicos em PDF.
                </p>

                <a
                    href="{{ route('reports.academic.class.bulletins') }}"
                    class="btn-report"
                >
                    <i class="fas fa-download"></i>
                    Gerar
                </a>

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