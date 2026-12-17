<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Assiduidade</title>
<link rel="icon" href="{{ asset('img/books.png') }}">
<link rel="stylesheet" href="{{ asset('css/style1.css') }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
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


/* Estilos específicos do formulário de edição, mantendo o template original */
.status-options {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    min-width: 380px;
}
.status-option {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 9px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.status-option input {
    margin: 0;
    accent-color: #1c359d;
}
.status-option.status-present { background: #f0fdf4; color: #15803d; }
.status-option.status-absent { background: #fef2f2; color: #b91c1c; }
.status-option.status-late { background: #fffbeb; color: #a16207; }
.status-option.status-justified { background: #f5f3ff; color: #6d28d9; }
.remarks-input {
    width: 100%;
    min-width: 180px;
    box-sizing: border-box;
    padding: 10px 11px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 12px;
}
.remarks-input:focus {
    outline: none;
    border-color: #1c359d;
    box-shadow: 0 0 0 3px rgba(28,53,157,.08);
}
.info-value {
    background: #f1f5f9 !important;
}
.form-alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}
.form-alert.success { background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; }
.form-alert.error { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
@media (max-width: 800px) {
    .status-options { min-width: 360px; }
}
</style>
</head>
<body>
<div class="navbar">
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>
    <div class="logo"><img src="{{ asset('img/logo.png') }}" alt="Logo"></div>
</div>

@include('partials.sidebargestacad')

<div class="main-content">
    <div class="attendance-wrapper">
        <div class="attendance-card">

            <div class="attendance-header">
                <div class="attendance-title-area">
                    <div class="attendance-title-icon"><i class="fas fa-calendar-check"></i></div>
                    <div>
                        <h2 class="attendance-title">Editar Assiduidade</h2>
                        <p class="attendance-subtitle">Atualize a presença e as observações dos alunos para esta aula.</p>
                    </div>
                </div>
                <a href="{{ route('attendance.listAttendance') }}" class="attendance-btn btn-secondary-att">
                    <i class="fas fa-arrow-left"></i> Voltar à lista
                </a>
            </div>

            @if(session('success'))
                <div class="form-alert success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="form-alert error">
                    <strong><i class="fas fa-exclamation-triangle"></i> Verifique os dados:</strong>
                    <ul style="margin:8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('attendance.update', $attendance->id) }}" method="POST" id="attendanceEditForm">
                @csrf
                @method('PUT')

                <input type="hidden" name="classe_id" value="{{ old('classe_id', $attendance->classe_id) }}">
                <input type="hidden" name="matiere_id" value="{{ old('matiere_id', $attendance->matiere_id) }}">
                <input type="hidden" name="lesson_number" value="{{ old('lesson_number', $attendance->lesson_number) }}">
                <input type="hidden" name="attendance_date" value="{{ old('attendance_date', \Illuminate\Support\Carbon::parse($attendance->attendance_date)->format('Y-m-d')) }}">

                <div class="filter-card">
                    <h3 class="filter-title"><i class="fas fa-info-circle"></i> Dados da aula</h3>
                    <div class="filter-area">
                        <div class="filter-box">
                            <label>Data</label>
                            <input class="info-value" type="text" value="{{ \Illuminate\Support\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}" disabled>
                        </div>
                        <div class="filter-box">
                            <label>Turma</label>
                            <input class="info-value" type="text" value="{{ $attendance->classe->code ?? $attendance->classe->name ?? $attendance->classe->nome ?? '—' }}" disabled>
                        </div>
                        <div class="filter-box">
                            <label>Matéria / Disciplina</label>
                            <input class="info-value" type="text" value="{{ $attendance->matiere->name ?? $attendance->matiere->nome ?? $attendance->matiere->designation ?? '—' }}" disabled>
                        </div>
                        <div class="filter-box">
                            <label>Número da aula</label>
                            <input class="info-value" type="text" value="{{ $attendance->lesson_number ?? '—' }}">
                        </div>
                    </div>
                </div>

                @php
                    $total = $attendanceStudents->count();
                    $presentes = $attendanceStudents->where('status', 'present')->count();
                    $ausentes = $attendanceStudents->where('status', 'absent')->count();
                    $atrasados = $attendanceStudents->where('status', 'late')->count();
                    $justificados = $attendanceStudents->where('status', 'justified')->count();
                @endphp

                <div class="statistics">
                    <div class="stat-card">
                        <div class="stat-icon stat-total"><i class="fas fa-clipboard-list"></i></div>
                        <div class="stat-content"><span class="stat-value" id="countTotal">{{ $total }}</span><span class="stat-label">Total de alunos</span></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-present"><i class="fas fa-user-check"></i></div>
                        <div class="stat-content"><span class="stat-value" id="countPresent">{{ $presentes }}</span><span class="stat-label">Presentes</span></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-absent"><i class="fas fa-user-times"></i></div>
                        <div class="stat-content"><span class="stat-value" id="countAbsent">{{ $ausentes }}</span><span class="stat-label">Ausentes</span></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-late"><i class="fas fa-clock"></i></div>
                        <div class="stat-content"><span class="stat-value" id="countLate">{{ $atrasados }}</span><span class="stat-label">Atrasados</span></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-justified"><i class="fas fa-file-medical"></i></div>
                        <div class="stat-content"><span class="stat-value" id="countJustified">{{ $justificados }}</span><span class="stat-label">Justificados</span></div>
                    </div>
                </div>

                <div class="table-header">
                    <h3 class="table-title"><i class="fas fa-table"></i> Assiduidade dos alunos</h3>
                    <div class="table-header-actions">
                        <span class="result-counter">{{ $total }} {{ $total === 1 ? 'aluno' : 'alunos' }}</span>
                    </div>
                </div>

                <div class="table-container">
                    <table class="attendance-table" style="min-width:1100px;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Matrícula</th>
                                <th>Aluno</th>
                                <th>Estado da assiduidade</th>
                                <th>Observações</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($attendanceStudents as $registo)
                            @php
                                $aluno = $registo->eleve;
                                $nomeAluno = trim(implode(' ', array_filter([
                                    $aluno->nome ?? $aluno->firstname ?? $aluno->first_name ?? $aluno->name ?? '',
                                    $aluno->apelido ?? $aluno->lastname ?? $aluno->last_name ?? ''
                                ])));
                                $eleveId = $registo->eleve_id;
                                $matricula = $aluno->matricule ?? $aluno->matricula ?? $aluno->registration_number ?? '';
                                $estado = old("attendance.$eleveId", $registo->status ?? 'present');
                                $observacao = old("remarks.$eleveId", $registo->remarks ?? '');
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $matricula ?: '—' }}</td>
                                <td>
                                    <div class="student-info">
                                        <div class="student-avatar">{{ strtoupper(substr($nomeAluno ?: 'A', 0, 1)) }}</div>
                                        <div>
                                            <span class="student-name">{{ $nomeAluno ?: 'Aluno não identificado' }}</span>
                                            @if($matricula)
                                                <span class="student-number">Matrícula: {{ $matricula }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="status-options">
                                        @foreach([
                                            'present' => ['Presente', 'status-present'],
                                            'absent' => ['Ausente', 'status-absent'],
                                            'late' => ['Atrasado', 'status-late'],
                                            'justified' => ['Justificado', 'status-justified']
                                        ] as $valor => $info)
                                            <label class="status-option {{ $info[1] }}">
                                                <input type="radio" name="attendance[{{ $eleveId }}]" value="{{ $valor }}" {{ $estado === $valor ? 'checked' : '' }} required>
                                                <span>{{ $info[0] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="remarks-input" name="remarks[{{ $eleveId }}]" value="{{ $observacao }}" maxlength="255" placeholder="Observações (opcional)">
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="table-message"><i class="fas fa-exclamation-circle"></i>Não foram encontrados alunos para esta aula.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="filter-actions">
                    <span style="font-size:12px;color:#64748b;"><i class="fas fa-info-circle"></i> Confirme os estados antes de guardar.</span>
                    <div class="filter-right-actions">
                        <a href="{{ route('attendance.listAttendance') }}" class="attendance-btn btn-secondary-att"><i class="fas fa-times"></i> Cancelar</a>
                        <button type="submit" class="attendance-btn btn-success-att"><i class="fas fa-save"></i> Guardar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleMenu() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    if (sidebar) sidebar.classList.toggle("open");
    if (overlay) overlay.classList.toggle("active");
}
function toggleSubmenu(element) {
    if (!element) return;
    element.classList.toggle("open");
    const submenu = element.nextElementSibling;
    if (submenu) submenu.style.display = submenu.style.display === "flex" ? "none" : "flex";
}
const overlay = document.getElementById("overlay");
if (overlay) {
    overlay.addEventListener("click", function () {
        document.getElementById("sidebar")?.classList.remove("open");
        overlay.classList.remove("active");
    });
}

/* Atualiza as estatísticas em tempo real quando se altera o estado */
function updateAttendanceStats() {
    const radios = document.querySelectorAll('input[type="radio"][name^="attendance["]:checked');
    let counts = {present: 0, absent: 0, late: 0, justified: 0};
    radios.forEach(radio => { if (counts[radio.value] !== undefined) counts[radio.value]++; });
    document.getElementById('countPresent').textContent = counts.present;
    document.getElementById('countAbsent').textContent = counts.absent;
    document.getElementById('countLate').textContent = counts.late;
    document.getElementById('countJustified').textContent = counts.justified;
    document.getElementById('countTotal').textContent = radios.length;
}
document.querySelectorAll('input[type="radio"][name^="attendance["]').forEach(radio => {
    radio.addEventListener('change', updateAttendanceStats);
});
updateAttendanceStats();
</script>
</body>
</html>
