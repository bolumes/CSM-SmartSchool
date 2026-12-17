<!DOCTYPE html>

<html lang="pt-PT">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Lista de Assiduidade</title>

<link rel="icon" href="{{ asset('img/books.png') }}">

<link rel="stylesheet" href="{{ asset('css/style1.css') }}">

<link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    rel="stylesheet"
>

<style>

/* =====================================================
   BASE
===================================================== */

.attendance-wrapper {
    width: 100%;
    padding: 25px;
    box-sizing: border-box;
}

.attendance-card {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 14px;
    padding: 25px;
    box-sizing: border-box;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
}

/* =====================================================
   HEADER
===================================================== */

.attendance-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.attendance-title-area {
    display: flex;
    align-items: center;
    gap: 14px;
}

.attendance-title-icon {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: #1c359d;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.attendance-title {
    margin: 0;
    color: #1c359d;
    font-size: 27px;
    font-weight: 700;
}

.attendance-subtitle {
    margin: 5px 0 0;
    color: #777;
    font-size: 13px;
}

/* =====================================================
   BUTTONS
===================================================== */

.attendance-btn {
    border: none;
    border-radius: 8px;
    padding: 10px 16px;
    cursor: pointer;
    color: #ffffff;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.attendance-btn:hover {
    transform: translateY(-1px);
    opacity: .92;
    color: #ffffff;
}

.attendance-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none;
}

.btn-primary-att {
    background: #1c359d;
}

.btn-success-att {
    background: #16a34a;
}

.btn-danger-att {
    background: #dc2626;
}

.btn-warning-att {
    background: #eab308;
    color: #111;
}

.btn-warning-att:hover {
    color: #111;
}

.btn-info-att {
    background: #2563eb;
}

.btn-secondary-att {
    background: #64748b;
}

/* =====================================================
   FILTER AREA
===================================================== */

.filter-card {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 22px;
}

.filter-title {
    color: #1c359d;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 17px;
}

.filter-title i {
    margin-right: 7px;
}

.filter-area {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.filter-box label {
    display: block;
    margin-bottom: 7px;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.filter-box select,
.filter-box input {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #ffffff;
    outline: none;
    box-sizing: border-box;
    color: #374151;
    font-size: 13px;
}

.filter-box select:focus,
.filter-box input:focus {
    border-color: #1c359d;
    box-shadow: 0 0 0 3px rgba(28,53,157,.08);
}

.filter-box select:disabled {
    background: #f1f5f9;
    cursor: not-allowed;
}

.search-box {
    position: relative;
}

.search-box i {
    position: absolute;
    left: 13px;
    top: 13px;
    color: #94a3b8;
    pointer-events: none;
}

.search-box input {
    padding-left: 37px;
}

/* =====================================================
   FILTER ACTIONS
===================================================== */

.filter-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 17px;
    padding-top: 17px;
    border-top: 1px solid #e5e7eb;
    flex-wrap: wrap;
}

.quick-buttons {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

.quick-btn {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #475569;
    border-radius: 20px;
    padding: 7px 12px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
    transition: .2s;
}

.quick-btn:hover {
    background: #f1f5f9;
}

.quick-btn.active {
    box-shadow: 0 0 0 2px rgba(28,53,157,.12);
}

.quick-btn.present.active {
    background: #dcfce7;
    color: #15803d;
    border-color: #86efac;
}

.quick-btn.absent.active {
    background: #fee2e2;
    color: #b91c1c;
    border-color: #fca5a5;
}

.quick-btn.late.active {
    background: #fef3c7;
    color: #a16207;
    border-color: #fcd34d;
}

.quick-btn.justified.active {
    background: #ede9fe;
    color: #6d28d9;
    border-color: #c4b5fd;
}

.filter-right-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

/* =====================================================
   EXPORT BUTTON
===================================================== */

.export-btn {
    background: #15803d;
    color: #ffffff;
}

.export-btn:hover {
    background: #166534;
    color: #ffffff;
}

.export-btn i {
    font-size: 14px;
}

/* =====================================================
   STATISTICS
===================================================== */

.statistics {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 14px;
    margin-bottom: 22px;
}

.stat-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 11px;
    padding: 17px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-sizing: border-box;
}

.stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-total {
    background: #eff6ff;
    color: #2563eb;
}

.stat-present {
    background: #f0fdf4;
    color: #16a34a;
}

.stat-absent {
    background: #fef2f2;
    color: #dc2626;
}

.stat-late {
    background: #fffbeb;
    color: #d97706;
}

.stat-justified {
    background: #f5f3ff;
    color: #7c3aed;
}

.stat-content {
    min-width: 0;
}

.stat-value {
    display: block;
    font-size: 22px;
    font-weight: 800;
    color: #1e293b;
    line-height: 1;
}

.stat-label {
    display: block;
    margin-top: 5px;
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
}

/* =====================================================
   TABLE HEADER
===================================================== */

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.table-title {
    margin: 0;
    color: #1e293b;
    font-size: 17px;
    font-weight: 700;
}

.table-title i {
    color: #1c359d;
    margin-right: 7px;
}

.table-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.result-counter {
    background: #eff6ff;
    color: #1d4ed8;
    border-radius: 20px;
    padding: 6px 11px;
    font-size: 11px;
    font-weight: 700;
}

/* =====================================================
   TABLE
===================================================== */

.table-container {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
}

.attendance-table {
    width: 100%;
    min-width: 1100px;
    border-collapse: collapse;
    background: #ffffff;
}

.attendance-table thead th {
    background: #f8fafc;
    color: #475569;
    padding: 13px 12px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
    white-space: nowrap;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
}

.attendance-table tbody td {
    padding: 13px 12px;
    border-bottom: 1px solid #f1f5f9;
    color: #334155;
    font-size: 12px;
    vertical-align: middle;
}

.attendance-table tbody tr:hover {
    background: #f8fafc;
}

.attendance-table tbody tr:last-child td {
    border-bottom: none;
}

/* =====================================================
   STUDENT
===================================================== */

.student-info {
    display: flex;
    align-items: center;
    gap: 9px;
}

.student-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #dbeafe;
    color: #1d4ed8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
    flex-shrink: 0;
}

.student-name {
    color: #1e293b;
    font-weight: 700;
    white-space: nowrap;
}

.student-number {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-top: 2px;
}

/* =====================================================
   DATE
===================================================== */

.date-main {
    display: block;
    font-weight: 700;
    color: #334155;
    white-space: nowrap;
}

.date-day {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-top: 2px;
}

/* =====================================================
   LESSON
===================================================== */

.lesson-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* =====================================================
   CLASS / SUBJECT
===================================================== */

.class-code {
    color: #334155;
    font-weight: 700;
    white-space: nowrap;
}

.subject-name {
    color: #475569;
    font-weight: 600;
}

/* =====================================================
   USER
===================================================== */

.user-info {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.user-avatar {
    width: 29px;
    height: 29px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 9px;
    font-weight: 800;
}

.user-name {
    color: #475569;
    font-weight: 600;
    font-size: 11px;
}

/* =====================================================
   STATUS
===================================================== */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: 20px;
    padding: 6px 10px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-badge i {
    font-size: 9px;
}

.status-present {
    color: #15803d;
    background: #dcfce7;
}

.status-absent {
    color: #b91c1c;
    background: #fee2e2;
}

.status-late {
    color: #a16207;
    background: #fef3c7;
}

.status-justified {
    color: #6d28d9;
    background: #ede9fe;
}

.status-default {
    color: #475569;
    background: #f1f5f9;
}

/* =====================================================
   REMARKS
===================================================== */

.remarks {
    max-width: 230px;
    color: #64748b;
    line-height: 1.4;
}

.remarks.empty {
    color: #cbd5e1;
    font-style: italic;
}

/* =====================================================
   ACTION
===================================================== */

.action-cell {
    white-space: nowrap;
    text-align: center;
}

.edit-btn {
    width: 32px;
    height: 32px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #2563eb;
    text-decoration: none;
    transition: .2s;
}

.edit-btn:hover {
    background: #dbeafe;
    color: #1d4ed8;
}

/* =====================================================
   EMPTY / LOADING
===================================================== */

.table-message {
    text-align: center;
    padding: 50px 20px !important;
    color: #94a3b8 !important;
}

.table-message i {
    display: block;
    font-size: 35px;
    margin-bottom: 12px;
    color: #cbd5e1;
}

.loading-spinner {
    width: 30px;
    height: 30px;
    border: 3px solid #e2e8f0;
    border-top-color: #1c359d;
    border-radius: 50%;
    margin: 0 auto 12px;
    animation: spin .8s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1200px) {

    .filter-area {
        grid-template-columns: repeat(2, 1fr);
    }

    .statistics {
        grid-template-columns: repeat(3, 1fr);
    }

}

@media (max-width: 800px) {

    .attendance-wrapper {
        padding: 15px;
    }

    .attendance-card {
        padding: 18px;
    }

    .statistics {
        grid-template-columns: repeat(2, 1fr);
    }

    .attendance-title {
        font-size: 22px;
    }

}

@media (max-width: 600px) {

    .attendance-wrapper {
        padding: 10px;
    }

    .attendance-card {
        padding: 14px;
    }

    .filter-area {
        grid-template-columns: 1fr;
    }

    .statistics {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .stat-card {
        padding: 12px;
    }

    .stat-icon {
        width: 36px;
        height: 36px;
    }

    .stat-value {
        font-size: 18px;
    }

    .filter-actions {
        align-items: flex-start;
        flex-direction: column;
    }

    .filter-right-actions {
        width: 100%;
    }

    .filter-right-actions .attendance-btn {
        flex: 1;
    }

    .table-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .table-header-actions {
        width: 100%;
    }

    .table-header-actions .attendance-btn {
        flex: 1;
    }

}



/* Mensagem de sucesso ao atualizar a assiduidade */
.form-alert {
    padding: 12px 16px;
    margin-bottom: 18px;
    border-radius: 8px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-alert.success {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
}


</style>

</head>

<body>

    @php
        //
        $canEditAttendance = !in_array(Auth::user()->function, [
            'Parent',
            'Eleve',
            'Se_Administratif',
            'Se_Directive',
            'Se_Financier'
        ]);
    @endphp
<!-- =====================================================
     NAVBAR
===================================================== -->

<div class="navbar">

    <div
        class="menu-toggle"
        onclick="toggleMenu()"
    >
        ☰
    </div>

    <div class="logo">

        <img src="{{ asset('img/logo.png') }}">

    </div>

</div>

@include('partials.sidebargestacad')


<!-- =====================================================
     MAIN
===================================================== -->

<div class="main-content">

<div class="attendance-wrapper">

<div class="attendance-card">


<!-- =====================================================
     HEADER
===================================================== -->

<div class="attendance-header">

    <div class="attendance-title-area">

        <div class="attendance-title-icon">

            <i class="fas fa-calendar-check"></i>

        </div>

        <div>

            <h2 class="attendance-title">
                Lista de Assiduidade
            </h2>

            <p class="attendance-subtitle">
                Consulte e acompanhe a assiduidade dos alunos.
            </p>

        </div>

    </div>


    @php
        $user = Auth::user();

        $canCreateAttendance =
            $user->role === 'admin' ||
            in_array($user->function, [
                'Se_Pedagogique',
                'Admin',
                'Direction',
                'Professeur',
            ]);
    @endphp

    @if($canCreateAttendance)
        <a
            href="{{ route('attendance.create') }}"
            class="attendance-btn btn-primary-att"
        >
            <i class="fas fa-plus-circle"></i>
            Nova Assiduidade
        </a>
    @endif

</div>


<!-- =====================================================
     FILTROS
===================================================== -->

<div class="filter-card">

    <h3 class="filter-title">

        <i class="fas fa-filter"></i>

        Filtros

    </h3>


    <div class="filter-area">


        <!-- NÍVEL -->

        <div class="filter-box">

            <label for="niveau">
                Nível
            </label>

            <select id="niveau">

                <option value="">
                    Selecionar nível...
                </option>

                <option value="Maternelle">
                    Maternelle
                </option>

                <option value="Élémentaire">
                    Élémentaire
                </option>

                <option value="Collège">
                    Collège
                </option>

                <option value="Lycée">
                    Lycée
                </option>

            </select>

        </div>


        <!-- TURMA -->

        <div class="filter-box">

            <label for="classe_id">
                Turma
            </label>

            <select
                id="classe_id"
                disabled
            >

                <option value="">
                    Escolha primeiro o nível
                </option>

            </select>

        </div>


        <!-- MATÉRIA -->

        <div class="filter-box">

            <label for="matiere_id">
                Matéria / Disciplina
            </label>

            <select
                id="matiere_id"
                disabled
            >

                <option value="">
                    Escolha primeiro a turma
                </option>

            </select>

        </div>


        <!-- DATA -->

        <div class="filter-box">

            <label for="attendance_date">
                Data
            </label>

            <input
                type="date"
                id="attendance_date"
            >

        </div>


        <!-- ESTADO -->

        <div class="filter-box">

            <label for="status">
                Estado
            </label>

            <select id="status">

                <option value="">
                    Todos os estados
                </option>

                <option value="present">
                    Presente
                </option>

                <option value="absent">
                    Ausente
                </option>

                <option value="late">
                    Atrasado
                </option>

                <option value="justified">
                    Justificado
                </option>

            </select>

        </div>


        <!-- PESQUISA -->

        <div class="filter-box">

            <label for="student_search">
                Pesquisar aluno
            </label>

            <div class="search-box">

                <i class="fas fa-search"></i>

                <input
                    type="text"
                    id="student_search"
                    placeholder="Nome do aluno..."
                    autocomplete="off"
                >

            </div>

        </div>

    </div>


    <!-- =================================================
         AÇÕES
    ================================================== -->

    <div class="filter-actions">


        <div class="quick-buttons">

            <button
                type="button"
                class="quick-btn active"
                data-status=""
            >
                Todos
            </button>


            <button
                type="button"
                class="quick-btn present"
                data-status="present"
            >

                <i class="fas fa-check"></i>

                Presentes

            </button>


            <button
                type="button"
                class="quick-btn absent"
                data-status="absent"
            >

                <i class="fas fa-times"></i>

                Ausentes

            </button>


            <button
                type="button"
                class="quick-btn late"
                data-status="late"
            >

                <i class="fas fa-clock"></i>

                Atrasados

            </button>


            <button
                type="button"
                class="quick-btn justified"
                data-status="justified"
            >

                <i class="fas fa-file-medical"></i>

                Justificados

            </button>

        </div>


        <div class="filter-right-actions">

            <button
                type="button"
                class="attendance-btn btn-secondary-att"
                id="clearFilters"
            >

                <i class="fas fa-undo"></i>

                Limpar

            </button>


            <button
                type="button"
                class="attendance-btn btn-primary-att"
                id="applyFilters"
            >

                <i class="fas fa-search"></i>

                Filtrar

            </button>

        </div>

    </div>

</div>


<!-- =====================================================
     ESTATÍSTICAS
===================================================== -->

<div class="statistics">


    <div class="stat-card">

        <div class="stat-icon stat-total">

            <i class="fas fa-clipboard-list"></i>

        </div>

        <div class="stat-content">

            <span
                class="stat-value"
                id="totalAttendance"
            >
                0
            </span>

            <span class="stat-label">
                Total de Registos
            </span>

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon stat-present">

            <i class="fas fa-user-check"></i>

        </div>

        <div class="stat-content">

            <span
                class="stat-value"
                id="totalPresent"
            >
                0
            </span>

            <span class="stat-label">
                Presentes
            </span>

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon stat-absent">

            <i class="fas fa-user-times"></i>

        </div>

        <div class="stat-content">

            <span
                class="stat-value"
                id="totalAbsent"
            >
                0
            </span>

            <span class="stat-label">
                Ausentes
            </span>

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon stat-late">

            <i class="fas fa-clock"></i>

        </div>

        <div class="stat-content">

            <span
                class="stat-value"
                id="totalLate"
            >
                0
            </span>

            <span class="stat-label">
                Atrasados
            </span>

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon stat-justified">

            <i class="fas fa-file-medical"></i>

        </div>

        <div class="stat-content">

            <span
                class="stat-value"
                id="totalJustified"
            >
                0
            </span>

            <span class="stat-label">
                Justificados
            </span>

        </div>

    </div>


</div>


<!-- =====================================================
     TÍTULO DA TABELA
===================================================== -->

<div class="table-header">

    <h3 class="table-title">

        <i class="fas fa-table"></i>

        Registos de Assiduidade

    </h3>


    <div class="table-header-actions">

        <span
            class="result-counter"
            id="resultCounter"
        >
            0 registos
        </span>


        <!-- BOTÃO EXPORTAR -->

        <button
            type="button"
            id="exportAttendance"
            class="attendance-btn export-btn"
            style="display:none;"
            disabled
        >

            <i class="fas fa-file-excel"></i>

            Exportar

        </button>

    </div>

</div>


<!-- =====================================================
     TABELA
===================================================== -->

<div class="table-container">

    <table class="attendance-table">

        <thead>

            <tr>

                <th>
                    Data
                </th>

                <th>
                    Aula
                </th>

                <th>
                    Matrícula
                </th>

                <th>
                    Aluno
                </th>

                <th>
                    Turma
                </th>

                <th>
                    Disciplina
                </th>

                <th>
                    Registado por
                </th>

                <th>
                    Estado
                </th>

                <th>
                    Observações
                </th>

                @if($canEditAttendance)
                    <th>
                        Ações
                    </th>
                @endif
            </tr>

        </thead>


        <tbody id="table-body">

            <tr>

                <td
                    colspan="10"
                    class="table-message"
                >

                    <i class="fas fa-filter"></i>

                    Selecione um nível e uma turma para visualizar os registos.

                </td>

            </tr>

        </tbody>

    </table>

</div>


</div>

</div>

</div>


<script>

/* =====================================================
   MENU
===================================================== */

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


const overlay =
    document.getElementById("overlay");


if (overlay) {

    overlay.addEventListener(
        "click",
        function () {

            const sidebar =
                document.getElementById("sidebar");

            if (sidebar) {
                sidebar.classList.remove("open");
            }

            overlay.classList.remove("active");

        }
    );

}


/* =====================================================
   ELEMENTOS
===================================================== */

const niveau =
    document.getElementById("niveau");

const classe =
    document.getElementById("classe_id");

const matiere =
    document.getElementById("matiere_id");

const status =
    document.getElementById("status");

const attendanceDate =
    document.getElementById("attendance_date");

const studentSearch =
    document.getElementById("student_search");

const tableBody =
    document.getElementById("table-body");

const exportAttendance =
    document.getElementById("exportAttendance");


/*
 * Todos os registos carregados da API.
 */
let attendanceData = [];


/*
 * Apenas os registos atualmente filtrados.
 *
 * É esta variável que será usada
 * pelo botão Exportar.
 */
let filteredAttendanceData = [];


/* =====================================================
   NÍVEL -> TURMAS
===================================================== */


if (niveau) {

    niveau.addEventListener(
        "change",
        function () {

            carregarClasses();
            carregarMateriasPorNivel();

        }
    );

}

function carregarMateriasPorNivel()
{
    const level = niveau.value;

    matiere.disabled = true;

    matiere.innerHTML = `
        <option value="">
            Carregando matérias...
        </option>
    `;

    if (!level)
    {
        matiere.innerHTML = `
            <option value="">
                Escolha primeiro o nível
            </option>
        `;
        return;
    }

    fetch(
        "/attendance/matieres-by-niveau/" +
        encodeURIComponent(level),
        {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            }
        }
    )
    .then(response => {

        if (!response.ok) {
            throw new Error(
                "Erro ao carregar matérias."
            );
        }

        return response.json();

    })
    .then(data => {

        matiere.innerHTML = `
            <option value="">
                Todas as matérias
            </option>
        `;

        data.forEach(item => {

            const option =
                document.createElement("option");

            option.value =
                item.id;

            option.textContent =
                item.name ??
                item.nome ??
                item.designation ??
                "Matéria";

            matiere.appendChild(option);

        });

        matiere.disabled = false;

    })
    .catch(error => {

        console.error(error);

        matiere.innerHTML = `
            <option value="">
                Erro ao carregar matérias
            </option>
        `;

    });

}


function carregarClasses() {

    const level =
        niveau.value;


    classe.disabled = true;

    matiere.disabled = true;


    matiere.innerHTML = `
        <option value="">
            Escolha primeiro a turma
        </option>
    `;


    classe.innerHTML = `
        <option value="">
            Carregando turmas...
        </option>
    `;


    tableBody.innerHTML = `
        <tr>
            <td colspan="10" class="table-message">
                <i class="fas fa-spinner fa-spin"></i>
                Carregando turmas...
            </td>
        </tr>
    `;


    /*
     * Esconde exportação enquanto
     * não existem resultados filtrados.
     */
    esconderExportacao();


    if (!level) {

        classe.innerHTML = `
            <option value="">
                Escolha primeiro o nível
            </option>
        `;

        matiere.innerHTML = `
            <option value="">
                Escolha primeiro a turma
            </option>
        `;

        attendanceData = [];

        filteredAttendanceData = [];

        atualizarEstatisticas([]);

        return;

    }


    fetch(
        "/attendance/classes-by-niveau/" +
        encodeURIComponent(level),
        {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            }
        }
    )

    .then(function(response) {

        if (!response.ok) {

            throw new Error(
                "Erro ao carregar turmas."
            );

        }

        return response.json();

    })

    .then(function(data) {

        classe.innerHTML = `
            <option value="">
                Selecionar turma...
            </option>
        `;


        const classes =
            Array.isArray(data)
                ? data
                : (
                    Array.isArray(data.classes)
                        ? data.classes
                        : []
                );


        if (classes.length === 0) {

            classe.innerHTML = `
                <option value="">
                    Nenhuma turma encontrada
                </option>
            `;

            attendanceData = [];

            filteredAttendanceData = [];

            atualizarEstatisticas([]);

            mostrarMensagem(
                "Nenhuma turma encontrada para este nível."
            );

            return;

        }


        classes.forEach(function(item) {

            const option =
                document.createElement("option");


            option.value =
                item.id;


            option.textContent =
                item.code ??
                item.name ??
                item.nome ??
                item.designation ??
                "Turma #" + item.id;


            classe.appendChild(option);

        });


        classe.disabled = false;


        mostrarMensagem(
            "Selecione uma turma para visualizar a assiduidade."
        );

    })

    .catch(function(error) {

        console.error(error);


        classe.innerHTML = `
            <option value="">
                Erro ao carregar
            </option>
        `;


        matiere.innerHTML = `
            <option value="">
                Escolha primeiro a turma
            </option>
        `;


        matiere.disabled = true;


        attendanceData = [];

        filteredAttendanceData = [];


        atualizarEstatisticas([]);


        esconderExportacao();


        mostrarErro(
            "Não foi possível carregar as turmas."
        );

    });

}


/* =====================================================
   TURMA -> ASSIDUIDADE
===================================================== */

if (classe) {

    classe.addEventListener(
        "change",
        carregarAttendance
    );

}


function carregarAttendance()
{
    const classeId = classe.value;

    esconderExportacao();

    if (!classeId)
    {
        attendanceData = [];
        filteredAttendanceData = [];

        atualizarEstatisticas([]);

        mostrarMensagem(
            "Selecione uma turma para visualizar os registos."
        );

        return;
    }

    mostrarLoading();

    fetch(
        "/attendance/attendance-by-classe/" +
        encodeURIComponent(classeId),
        {
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json"
            }
        }
    )

    .then(function(response) {

        if (!response.ok)
        {
            throw new Error(
                "Erro ao carregar assiduidade."
            );
        }

        return response.json();

    })

    .then(function(data) {

        if (Array.isArray(data))
        {
            attendanceData = data;
        }
        else if (
            data &&
            Array.isArray(data.data)
        )
        {
            attendanceData = data.data;
        }
        else if (
            data &&
            Array.isArray(data.attendance)
        )
        {
            attendanceData = data.attendance;
        }
        else
        {
            attendanceData = [];
        }

        if (!Array.isArray(attendanceData))
        {
            attendanceData = [];
        }

        console.log(
            "Registos encontrados:",
            attendanceData.length
        );

        aplicarFiltros();

    })

    .catch(function(error) {

        console.error(error);

        attendanceData = [];
        filteredAttendanceData = [];

        atualizarEstatisticas([]);

        esconderExportacao();

        mostrarErro(
            "Não foi possível carregar os registos de assiduidade."
        );

    });

}

/* =====================================================
   CARREGAR MATÉRIAS
===================================================== */

function carregarMaterias(lista) {

    if (!matiere) {
        return;
    }


    matiere.innerHTML = `
        <option value="">
            Todas as matérias
        </option>
    `;


    matiere.disabled = true;


    const materias =
        new Map();


    if (!Array.isArray(lista)) {
        lista = [];
    }


    lista.forEach(function(item) {

        if (!item) {
            return;
        }


        const materia =
            item.matiere ??
            item.materia ??
            item.subject ??
            {};


        const id =
            materia.id ??
            item.matiere_id ??
            item.materia_id ??
            item.subject_id ??
            "";


        const nome =
            materia.name ??
            materia.nome ??
            materia.designation ??
            materia.title ??
            item.matiere_name ??
            item.materia_name ??
            item.subject_name ??
            "";


        if (id && nome) {

            materias.set(
                String(id),
                String(nome)
            );

        }

    });


    if (materias.size === 0) {

        matiere.innerHTML = `
            <option value="">
                Nenhuma matéria encontrada
            </option>
        `;

        return;

    }


    const materiasOrdenadas =
        Array.from(
            materias.entries()
        ).sort(function(a, b) {

            return a[1].localeCompare(
                b[1],
                "pt",
                {
                    sensitivity: "base"
                }
            );

        });


    materiasOrdenadas.forEach(
        function(item) {

            const id =
                item[0];

            const nome =
                item[1];


            const option =
                document.createElement("option");


            option.value =
                id;


            option.textContent =
                nome;


            matiere.appendChild(option);

        }
    );


    matiere.disabled = false;

}

@if(session('success'))
    <div class="form-alert success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

/* =====================================================
   FILTROS
===================================================== */

if (matiere) {

    matiere.addEventListener(
        "change",
        aplicarFiltros
    );

}


if (status) {

    status.addEventListener(
        "change",
        aplicarFiltros
    );

}


if (attendanceDate) {

    attendanceDate.addEventListener(
        "change",
        aplicarFiltros
    );

}


if (studentSearch) {

    studentSearch.addEventListener(
        "input",
        aplicarFiltros
    );

}


document
    .getElementById("applyFilters")
    ?.addEventListener(
        "click",
        aplicarFiltros
    );


function aplicarFiltros() {

    let lista =
        Array.isArray(attendanceData)
            ? [...attendanceData]
            : [];


    /*
     * =====================================================
     * MATÉRIA
     * =====================================================
     */

    if (
        matiere &&
        matiere.value
    ) {

        lista =
            lista.filter(function(item) {

                const materia =
                    item.matiere ??
                    item.materia ??
                    item.subject ??
                    {};


                const materiaId =
                    materia.id ??
                    item.matiere_id ??
                    item.materia_id ??
                    item.subject_id ??
                    "";


                return String(materiaId)
                    ===
                    String(matiere.value);

            });

    }


    /*
     * =====================================================
     * ESTADO
     * =====================================================
     */

    if (
        status &&
        status.value
    ) {

        lista =
            lista.filter(function(item) {

                return String(
                    item.status ?? ""
                ).toLowerCase()
                ===
                String(
                    status.value
                ).toLowerCase();

            });

    }


    /*
     * =====================================================
     * DATA
     * =====================================================
     */

    if (
        attendanceDate &&
        attendanceDate.value
    ) {

        lista =
            lista.filter(function(item) {

                return normalizarData(
                    item.attendance_date
                )
                ===
                attendanceDate.value;

            });

    }


    /*
     * =====================================================
     * PESQUISA POR ALUNO
     * =====================================================
     */

    if (
        studentSearch &&
        studentSearch.value.trim()
    ) {

        const search =
            studentSearch.value
                .trim()
                .toLowerCase();


        lista =
            lista.filter(function(item) {

                const aluno =
                    item.eleve ??
                    item.aluno ??
                    item.student ??
                    {};


                const nome =
                    [
                        aluno.nome,
                        aluno.firstname,
                        aluno.first_name,
                        aluno.apelido,
                        aluno.lastname,
                        aluno.last_name,
                        aluno.name
                    ]
                    .filter(Boolean)
                    .join(" ")
                    .toLowerCase();


                return nome.includes(search);

            });

    }


    /*
     * =====================================================
     * GUARDAR RESULTADO FILTRADO
     * =====================================================
     *
     * IMPORTANTE:
     *
     * O botão Exportar utiliza esta variável.
     */

    filteredAttendanceData =
        Array.isArray(lista)
            ? [...lista]
            : [];


    /*
     * Atualiza estatísticas.
     */

    atualizarEstatisticas(
        filteredAttendanceData
    );


    /*
     * Desenha a tabela.
     */

    desenharTabela(
        filteredAttendanceData
    );


    /*
     * Atualiza botão Exportar.
     */

    atualizarBotaoExportar(
        filteredAttendanceData
    );

}


/* =====================================================
   DESENHAR TABELA
===================================================== */

function desenharTabela(lista) {

    if (!Array.isArray(lista)) {
        lista = [];
    }


    if (!lista.length) {

        mostrarMensagem(
            "Nenhum registo encontrado com os filtros selecionados."
        );

        return;

    }


    /*
     * Criar uma cópia para não alterar
     * a lista original.
     */

    const listaOrdenada =
        [...lista];


    /*
     * Mais recentes primeiro.
     */

    listaOrdenada.sort(function(a, b) {

        return new Date(
            b.attendance_date ?? 0
        )
        -
        new Date(
            a.attendance_date ?? 0
        );

    });


    tableBody.innerHTML = "";


    listaOrdenada.forEach(function(item) {

        if (!item) {
            return;
        }


        const aluno =
            item.eleve ??
            item.aluno ??
            item.student ??
            {};


        const classeItem =
            item.classe ??
            item.classe_data ??
            {};


        const matiereItem =
            item.matiere ??
            item.materia ??
            item.subject ??
            {};


        const user =
            item.user ??
            {};


        const alunoNome =
            obterNomeAluno(aluno);


        const matricula =
            aluno.matricule ??
            aluno.matricula ??
            aluno.registration_number ??
            aluno.numero_matricula ??
            "";


        const classeNome =
            classeItem.code ??
            classeItem.name ??
            classeItem.nome ??
            classeItem.designation ??
            "—";


        const matiereNome =
            matiereItem.name ??
            matiereItem.nome ??
            matiereItem.designation ??
            matiereItem.title ??
            item.matiere_name ??
            item.materia_name ??
            item.subject_name ??
            "—";


        const userNome =
            obterNome(user) ||
            "Utilizador";


        const statusHtml =
            gerarStatus(
                item.status
            );


        const observacao =
            item.remarks ??
            "";


        const data =
            formatarData(
                item.attendance_date
            );


        const dia =
            formatarDia(
                item.attendance_date
            );


        const iniciaisAluno =
            obterIniciais(
                alunoNome
            );


        const iniciaisUser =
            obterIniciais(
                userNome
            );


        const row =
            document.createElement("tr");


        row.innerHTML = `

            <!-- DATA -->

            <td>

                <span class="date-main">
                    ${escapeHtml(data)}
                </span>

                <span class="date-day">
                    ${escapeHtml(dia)}
                </span>

            </td>


            <!-- AULA -->

            <td>

                <span class="lesson-badge">

                    <i class="fas fa-book-open"></i>

                    Aula
                    ${escapeHtml(
                        item.lesson_number ?? "—"
                    )}

                </span>

            </td>


            <!-- MATRÍCULA -->

            <td>

                ${
                    matricula
                        ? escapeHtml(matricula)
                        : '<span style="color:#cbd5e1;">—</span>'
                }

            </td>


            <!-- ALUNO -->

            <td>

                <div class="student-info">

                    <div class="student-avatar">

                        ${escapeHtml(
                            iniciaisAluno
                        )}

                    </div>

                    <div>

                        <span class="student-name">

                            ${escapeHtml(
                                alunoNome ||
                                "Aluno não identificado"
                            )}

                        </span>

                        ${
                            matricula
                                ? `
                                    <span class="student-number">
                                        Matrícula: ${escapeHtml(matricula)}
                                    </span>
                                  `
                                : ""
                        }

                    </div>

                </div>

            </td>


            <!-- TURMA -->

            <td>

                <span class="class-code">

                    ${escapeHtml(classeNome)}

                </span>

            </td>


            <!-- DISCIPLINA -->

            <td>

                <span class="subject-name">

                    ${escapeHtml(matiereNome)}

                </span>

            </td>


            <!-- USER -->

            <td>

                <div class="user-info">

                    <div class="user-avatar">

                        ${escapeHtml(
                            iniciaisUser
                        )}

                    </div>

                    <span class="user-name">

                        ${escapeHtml(userNome)}

                    </span>

                </div>

            </td>


            <!-- ESTADO -->

            <td>

                ${statusHtml}

            </td>


            <!-- OBSERVAÇÃO -->

            <td>

                ${
                    observacao
                        ? `
                            <div
                                class="remarks"
                                title="${escapeHtml(observacao)}"
                            >
                                ${escapeHtml(observacao)}
                            </div>
                          `
                        : `
                            <div class="remarks empty">
                                Sem observações
                            </div>
                          `
                }

            </td>


            <!-- AÇÃO -->

          @if($canEditAttendance)
            <td class="action-cell">

                ${
                    item.id
                        ? `
                            <a
                                href="/attendance/${encodeURIComponent(item.id)}/edit"
                                class="edit-btn"
                                title="Editar assiduidade"
                            >
                                <i class="fas fa-edit"></i>
                            </a>
                        `
                        : `
                            <span style="color:#cbd5e1;">
                                —
                            </span>
                        `
                }

            </td>
            @endif
        `;


        tableBody.appendChild(row);

    });

}


/* =====================================================
   STATUS
===================================================== */

function gerarStatus(statusValue) {

    const valor =
        String(
            statusValue ?? ""
        ).toLowerCase();


    switch (valor) {

        case "present":

            return `
                <span class="status-badge status-present">
                    <i class="fas fa-check"></i>
                    Presente
                </span>
            `;


        case "absent":

            return `
                <span class="status-badge status-absent">
                    <i class="fas fa-times"></i>
                    Ausente
                </span>
            `;


        case "late":

            return `
                <span class="status-badge status-late">
                    <i class="fas fa-clock"></i>
                    Atrasado
                </span>
            `;


        case "justified":

            return `
                <span class="status-badge status-justified">
                    <i class="fas fa-file-medical"></i>
                    Justificado
                </span>
            `;


        default:

            return `
                <span class="status-badge status-default">
                    ${escapeHtml(
                        statusValue || "Desconhecido"
                    )}
                </span>
            `;

    }

}


/* =====================================================
   ESTATÍSTICAS
===================================================== */

function atualizarEstatisticas(lista) {

    if (!Array.isArray(lista)) {
        lista = [];
    }


    const total =
        lista.length;


    const present =
        lista.filter(function(item) {

            return String(
                item.status ?? ""
            ).toLowerCase()
            === "present";

        }).length;


    const absent =
        lista.filter(function(item) {

            return String(
                item.status ?? ""
            ).toLowerCase()
            === "absent";

        }).length;


    const late =
        lista.filter(function(item) {

            return String(
                item.status ?? ""
            ).toLowerCase()
            === "late";

        }).length;


    const justified =
        lista.filter(function(item) {

            return String(
                item.status ?? ""
            ).toLowerCase()
            === "justified";

        }).length;


    document.getElementById(
        "totalAttendance"
    ).textContent = total;


    document.getElementById(
        "totalPresent"
    ).textContent = present;


    document.getElementById(
        "totalAbsent"
    ).textContent = absent;


    document.getElementById(
        "totalLate"
    ).textContent = late;


    document.getElementById(
        "totalJustified"
    ).textContent = justified;


    document.getElementById(
        "resultCounter"
    ).textContent =
        total +
        (
            total === 1
                ? " registo"
                : " registos"
        );

}


/* =====================================================
   BOTÃO EXPORTAR
===================================================== */

function atualizarBotaoExportar(lista) {

    if (!exportAttendance) {
        return;
    }


    if (
        Array.isArray(lista) &&
        lista.length > 0
    ) {

        exportAttendance.style.display =
            "inline-flex";

        exportAttendance.disabled =
            false;

    }
    else {

        esconderExportacao();

    }

}


/* =====================================================
   ESCONDER EXPORTAÇÃO
===================================================== */

function esconderExportacao() {

    if (!exportAttendance) {
        return;
    }


    exportAttendance.style.display =
        "none";


    exportAttendance.disabled =
        true;

}


/* =====================================================
   EXPORTAR ASSIDUIDADE
===================================================== */

if (exportAttendance) {

    exportAttendance.addEventListener(
        "click",
        exportarAttendance
    );

}


function exportarAttendance() {

    /*
     * Segurança:
     * nunca exportar uma variável inexistente.
     */

    if (
        !Array.isArray(filteredAttendanceData) ||
        filteredAttendanceData.length === 0
    ) {

        alert(
            "Não existem registos para exportar."
        );

        return;

    }


    /*
     * Cabeçalho do CSV.
     */

    const headers = [

        "Data",
        "Aula",
        "Matrícula",
        "Aluno",
        "Turma",
        "Disciplina",
        "Registado por",
        "Estado",
        "Observações"

    ];


    /*
     * Converter cada registo para uma linha.
     */

    const rows =
        filteredAttendanceData.map(
            function(item) {

                const aluno =
                    item.eleve ??
                    item.aluno ??
                    item.student ??
                    {};


                const classeItem =
                    item.classe ??
                    item.classe_data ??
                    {};


                const matiereItem =
                    item.matiere ??
                    item.materia ??
                    item.subject ??
                    {};


                const user =
                    item.user ??
                    {};


                const alunoNome =
                    obterNomeAluno(aluno);


                const matricula =
                    aluno.matricule ??
                    aluno.matricula ??
                    aluno.registration_number ??
                    aluno.numero_matricula ??
                    "";


                const classeNome =
                    classeItem.code ??
                    classeItem.name ??
                    classeItem.nome ??
                    classeItem.designation ??
                    "—";


                const matiereNome =
                    matiereItem.name ??
                    matiereItem.nome ??
                    matiereItem.designation ??
                    matiereItem.title ??
                    item.matiere_name ??
                    item.materia_name ??
                    item.subject_name ??
                    "—";


                const userNome =
                    obterNome(user) ||
                    "Utilizador";


                const estado =
                    obterEstadoTexto(
                        item.status
                    );


                const data =
                    formatarData(
                        item.attendance_date
                    );


                const aula =
                    item.lesson_number ??
                    "—";


                const observacao =
                    item.remarks ??
                    "";


                return [

                    data,

                    "Aula " + aula,

                    matricula,

                    alunoNome ||
                    "Aluno não identificado",

                    classeNome,

                    matiereNome,

                    userNome,

                    estado,

                    observacao

                ];

            }
        );


    /*
     * Construir CSV.
     */

    const csv =
        [
            headers,
            ...rows
        ]
        .map(function(row) {

            return row
                .map(function(value) {

                    return csvEscape(value);

                })
                .join(";");

        })
        .join("\r\n");


    /*
     * BOM UTF-8:
     *
     * ajuda o Excel a reconhecer
     * corretamente os caracteres:
     *
     * ã, ç, é, ó, etc.
     */

    const BOM =
        "\uFEFF";


    const blob =
        new Blob(
            [
                BOM + csv
            ],
            {
                type:
                    "text/csv;charset=utf-8;"
            }
        );


    /*
     * Criar download.
     */

    const url =
        URL.createObjectURL(blob);


    const link =
        document.createElement("a");


    link.href =
        url;


    /*
     * Nome do ficheiro.
     */

    const dataAtual =
        new Date();


    const ano =
        dataAtual.getFullYear();


    const mes =
        String(
            dataAtual.getMonth() + 1
        ).padStart(2, "0");


    const dia =
        String(
            dataAtual.getDate()
        ).padStart(2, "0");


    link.download =
        "lista_assiduidade_" +
        ano +
        "-" +
        mes +
        "-" +
        dia +
        ".csv";


    document.body.appendChild(link);


    link.click();


    document.body.removeChild(link);


    /*
     * Libertar memória.
     */

    setTimeout(function() {

        URL.revokeObjectURL(url);

    }, 100);

}


/* =====================================================
   ESCAPAR VALORES CSV
===================================================== */

function csvEscape(value) {

    if (
        value === null ||
        value === undefined
    ) {

        return '""';

    }


    const texto =
        String(value)
        .replace(/"/g, '""');


    return '"' + texto + '"';

}


/* =====================================================
   TEXTO DO ESTADO
===================================================== */

function obterEstadoTexto(statusValue) {

    const valor =
        String(
            statusValue ?? ""
        ).toLowerCase();


    switch (valor) {

        case "present":
            return "Presente";

        case "absent":
            return "Ausente";

        case "late":
            return "Atrasado";

        case "justified":
            return "Justificado";

        default:
            return statusValue || "Desconhecido";

    }

}


/* =====================================================
   BOTÕES RÁPIDOS
===================================================== */

document
    .querySelectorAll(".quick-btn")
    .forEach(function(button) {

        button.addEventListener(
            "click",
            function() {

                const value =
                    this.dataset.status ?? "";


                status.value =
                    value;


                document
                    .querySelectorAll(".quick-btn")
                    .forEach(function(btn) {

                        btn.classList.remove(
                            "active"
                        );

                    });


                this.classList.add(
                    "active"
                );


                aplicarFiltros();

            }
        );

    });


/* =====================================================
   LIMPAR FILTROS
===================================================== */

document
    .getElementById("clearFilters")
    ?.addEventListener(
        "click",
        function() {

            /*
             * Nível
             */

            niveau.value = "";


            /*
             * Turma
             */

            classe.value = "";

            classe.disabled = true;

            classe.innerHTML = `
                <option value="">
                    Escolha primeiro o nível
                </option>
            `;


            /*
             * Matéria
             */

            matiere.value = "";

            matiere.disabled = true;

            matiere.innerHTML = `
                <option value="">
                    Escolha primeiro a turma
                </option>
            `;


            /*
             * Estado
             */

            status.value = "";


            /*
             * Data
             */

            attendanceDate.value = "";


            /*
             * Pesquisa
             */

            studentSearch.value = "";


            /*
             * Botões rápidos
             */

            document
                .querySelectorAll(".quick-btn")
                .forEach(function(btn) {

                    btn.classList.remove(
                        "active"
                    );

                });


            /*
             * Ativar "Todos".
             */

            const todosButton =
                document.querySelector(
                    '.quick-btn[data-status=""]'
                );


            if (todosButton) {

                todosButton.classList.add(
                    "active"
                );

            }


            /*
             * Limpar dados.
             */

            attendanceData = [];

            filteredAttendanceData = [];


            /*
             * Estatísticas.
             */

            atualizarEstatisticas([]);


            /*
             * Esconder exportação.
             */

            esconderExportacao();


            /*
             * Mensagem.
             */

            mostrarMensagem(
                "Selecione um nível e uma turma para visualizar os registos."
            );

        }
    );


/* =====================================================
   LOADING
===================================================== */

function mostrarLoading() {

    tableBody.innerHTML = `

        <tr>

            <td
                colspan="10"
                class="table-message"
            >

                <div class="loading-spinner"></div>

                Carregando registos...

            </td>

        </tr>

    `;

}


/* =====================================================
   MENSAGEM
===================================================== */

function mostrarMensagem(texto) {

    tableBody.innerHTML = `

        <tr>

            <td
                colspan="10"
                class="table-message"
            >

                <i class="fas fa-clipboard-list"></i>

                ${escapeHtml(texto)}

            </td>

        </tr>

    `;

}


/* =====================================================
   ERRO
===================================================== */

function mostrarErro(texto) {

    tableBody.innerHTML = `

        <tr>

            <td
                colspan="10"
                class="table-message"
            >

                <i
                    class="fas fa-exclamation-triangle"
                    style="color:#ef4444;"
                ></i>

                <span style="color:#dc2626;">

                    ${escapeHtml(texto)}

                </span>

            </td>

        </tr>

    `;

}


/* =====================================================
   NOME DO ALUNO
===================================================== */

function obterNomeAluno(aluno) {

    if (!aluno) {
        return "";
    }


    const nome =
        aluno.nome ??
        "";


    const apelido =
        aluno.apelido ??
        "";


    const resultado =
        (
            nome +
            " " +
            apelido
        ).trim();


    if (resultado) {
        return resultado;
    }


    return obterNome(aluno);

}


/* =====================================================
   NOME GENÉRICO
===================================================== */

function obterNome(obj) {

    if (!obj) {
        return "";
    }


    const firstname =
        obj.firstname ??
        obj.first_name ??
        "";


    const lastname =
        obj.lastname ??
        obj.last_name ??
        "";


    const resultado =
        (
            firstname +
            " " +
            lastname
        ).trim();


    if (resultado) {
        return resultado;
    }


    return (
        obj.name ??
        obj.nome ??
        obj.full_name ??
        ""
    );

}


/* =====================================================
   INICIAIS
===================================================== */

function obterIniciais(nome) {

    if (!nome) {
        return "?";
    }


    const partes =
        nome
            .trim()
            .split(/\s+/)
            .filter(Boolean);


    if (partes.length === 1) {

        return partes[0]
            .substring(0, 2)
            .toUpperCase();

    }


    return (
        partes[0].charAt(0) +
        partes[partes.length - 1].charAt(0)
    ).toUpperCase();

}


/* =====================================================
   NORMALIZAR DATA
===================================================== */

function normalizarData(data) {

    if (!data) {
        return "";
    }


    if (
        typeof data === "string" &&
        /^\d{4}-\d{2}-\d{2}$/.test(data)
    ) {

        return data;

    }


    const date =
        new Date(data);


    if (isNaN(date.getTime())) {
        return "";
    }


    const year =
        date.getFullYear();


    const month =
        String(
            date.getMonth() + 1
        ).padStart(2, "0");


    const day =
        String(
            date.getDate()
        ).padStart(2, "0");


    return (
        year +
        "-" +
        month +
        "-" +
        day
    );

}


/* =====================================================
   FORMATAR DATA
===================================================== */

function formatarData(data) {

    const normalizada =
        normalizarData(data);


    if (!normalizada) {
        return "—";
    }


    const partes =
        normalizada.split("-");


    if (partes.length !== 3) {
        return normalizada;
    }


    return (
        partes[2] +
        "/" +
        partes[1] +
        "/" +
        partes[0]
    );

}


/* =====================================================
   DIA DA SEMANA
===================================================== */

function formatarDia(data) {

    const normalizada =
        normalizarData(data);


    if (!normalizada) {
        return "";
    }


    const date =
        new Date(
            normalizada +
            "T00:00:00"
        );


    if (isNaN(date.getTime())) {
        return "";
    }


    return date.toLocaleDateString(
        "pt-PT",
        {
            weekday: "long"
        }
    );

}


/* =====================================================
   ESCAPAR HTML
===================================================== */

function escapeHtml(value) {

    if (
        value === null ||
        value === undefined
    ) {

        return "";

    }


    return String(value)

        .replace(
            /&/g,
            "&amp;"
        )

        .replace(
            /</g,
            "&lt;"
        )

        .replace(
            />/g,
            "&gt;"
        )

        .replace(
            /"/g,
            "&quot;"
        )

        .replace(
            /'/g,
            "&#039;"
        );

}

</script>

</body>

</html>
