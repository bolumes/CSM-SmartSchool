
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM SmartSchool | Registar Assiduidade</title>

    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;  
        }

        body { background: #f5f7fb; }

        button, input, select { font-family: inherit; }

        .main-content {
            width: auto;
            max-width: none;
            margin-left: 0;
            padding: 20px;
            min-width: 0;
        }

        .attendance-fieldset {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 10px 0 20px;
            border: 0;
            border-top: 1px solid #1c359d;
            border-bottom: 1px solid #1c359d;
            min-width: 0;
        }

        .attendance-legend {
            max-width: 100%;
            padding: 0 15px;
            text-align: center;
        }

        .attendance-legend h4 {
            margin: 0;
            padding: 0 10px;
            color: #1c359d;
            font-size: 18px;
            font-weight: 700;
        }

        .attendance-card {
            width: 100%;
            max-width: 1500px;
            margin: 20px auto 0;
            padding: 28px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
            overflow: hidden;
        }

        .attendance-body {
            width: 100%;
            max-width: 1450px;
            margin: 0 auto;
            min-width: 0;
        }

        .attendance-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e9edf3;
        }

        .attendance-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .attendance-header-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eef2ff;
            color: #1c359d;
            border-radius: 10px;
            font-size: 19px;
        }

        .attendance-header-title {
            margin: 0;
            color: #1f2937;
            font-size: 19px;
            font-weight: 700;
        }

        .attendance-header-subtitle {
            margin: 3px 0 0;
            color: #6b7280;
            font-size: 13px;
        }

        .attendance-form-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            width: 100%;
            margin-bottom: 18px;
        }

        .attendance-form-row.row-small {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .form-group { min-width: 0; width: 100%; }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
        }

        .form-control {
            display: block;
            width: 100%;
            max-width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #fff;
            color: #1f2937;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #1c359d;
            box-shadow: 0 0 0 3px rgba(28,53,157,.10);
        }

        .form-control:disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .teacher-control {
            background: #f8fafc;
            cursor: default;
        }

        .alert-success, .alert-danger {
            width: 100%;
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #198754;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc3545;
        }

        .alert-danger ul { margin-bottom: 0; }

        .info-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            width: 100%;
            margin: 22px 0 15px;
            flex-wrap: wrap;
        }

        #studentCounter {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 13px;
            background: #f1f5ff;
            border: 1px solid #dce4ff;
            border-radius: 8px;
            color: #1c359d;
            font-size: 13px;
            font-weight: 700;
        }

        .attendance-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .attendance-btn {
            min-height: 40px;
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        .attendance-btn:hover { opacity: .9; }
        .btn-success { background: #198754; }
        .btn-danger { background: #dc3545; }
        .btn-warning { background: #f59e0b; }
        .btn-info { background: #0ea5e9; }

        .attendance-divider {
            width: 100%;
            margin: 20px 0;
            border: 0;
            border-top: 1px solid #e5e7eb;
        }

        .table-wrapper {
            width: 100%;
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }

        .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .attendance-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            background: #fff;
        }

        .attendance-table th {
            padding: 13px 10px;
            background: #1c359d;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            font-size: 13px;
        }

        .attendance-table th.student-column {
            min-width: 220px;
            text-align: left;
        }

        .attendance-table th.observation-column { min-width: 260px; }

        .attendance-table td {
            padding: 10px;
            border-bottom: 1px solid #edf0f4;
            color: #374151;
            text-align: center;
            vertical-align: middle;
            font-size: 13px;
        }

        .attendance-table tbody tr:last-child td { border-bottom: 0; }
        .attendance-table tbody tr:hover { background: #f8fafc; }

        .attendance-table td.student-name {
            text-align: left;
            font-weight: 600;
            color: #1f2937;
        }

        .student-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            background: #f1f5f9;
            border-radius: 50%;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
        }

        .attendance-table input[type="radio"] {
            width: 18px;
            height: 18px;
            margin: 0;
            cursor: pointer;
            accent-color: #1c359d;
        }

        .attendance-table input[type="text"] {
            width: 100%;
            min-width: 200px;
            min-height: 38px;
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
        }

        .empty-state {
            padding: 45px 20px !important;
            color: #6b7280 !important;
            text-align: center !important;
        }

        .empty-state i {
            margin-bottom: 10px;
            color: #94a3b8;
            font-size: 28px;
        }

        .empty-state-title {
            margin: 0 0 4px;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .empty-state-text {
            margin: 0;
            color: #94a3b8;
            font-size: 13px;
        }

        .save-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            width: 100%;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            flex-wrap: wrap;
        }

        .save-info {
            color: #6b7280;
            font-size: 13px;
        }

        .save-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .save-actions a, .save-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 44px;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-save {
            border: 0;
            background: #198754;
            color: #fff;
        }

        .btn-save:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        @media (max-width: 1200px) {
            .main-content { padding: 15px; }
            .attendance-card { padding: 22px; }
            .attendance-form-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 900px) {
            .main-content { padding: 12px; }
            .attendance-card { padding: 18px; }
            .attendance-header { align-items: flex-start; }
            .attendance-actions { width: 100%; justify-content: flex-start; }
        }

        @media (max-width: 768px) {
            .main-content { width: 100%; padding: 8px; }
            .attendance-fieldset { padding: 7px 0 12px; }
            .attendance-legend { padding: 0 8px; }
            .attendance-legend h4 { font-size: 16px; }
            .attendance-card { margin-top: 12px; padding: 14px 10px; border-radius: 8px; }
            .attendance-header-title { font-size: 16px; }
            .attendance-form-row, .attendance-form-row.row-small {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-bottom: 12px;
            }
            .info-bar { flex-direction: column; align-items: stretch; }
            #studentCounter { justify-content: center; }
            .attendance-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .attendance-btn { width: 100%; min-height: 42px; padding: 8px 5px; }
            .attendance-table { min-width: 820px; }
            .save-container { flex-direction: column; align-items: stretch; }
            .save-info { text-align: center; }
            .save-actions { display: grid; grid-template-columns: 1fr 1.5fr; }
            .save-actions a, .save-actions button { width: 100%; }
        }

        @media (max-width: 480px) {
            .main-content { padding: 5px; }
            .attendance-card { padding: 12px 8px; }
            .attendance-header-left { width: 100%; }
            .attendance-actions { grid-template-columns: 1fr 1fr; }
            .attendance-btn { font-size: 11px; }
            .attendance-btn i { display: block; margin-bottom: 2px; }
            .save-actions { grid-template-columns: 1fr; }
        }

        @media (max-width: 360px) {
            .attendance-card { padding: 10px 6px; }
            .attendance-actions { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
        </div>
    </div>

    @include('partials.sidebargestacad')

    <div class="main-content">
        <fieldset class="attendance-fieldset">
            <legend class="attendance-legend">
                <h4>Registar Assiduidade</h4>
            </legend>

            <div class="attendance-card">
                <div class="attendance-body">

                    <div class="attendance-header">
                        <div class="attendance-header-left">
                            <div class="attendance-header-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div>
                                <h2 class="attendance-header-title">Registar Assiduidade</h2>
                                <p class="attendance-header-subtitle">
                                    Selecione a turma e a disciplina e marque a presença dos alunos.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert-danger">
                            <strong>
                                <i class="fas fa-exclamation-triangle"></i>
                                Verifique os seguintes erros:
                            </strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('attendance.store') }}"
                          method="POST"
                          id="attendanceForm">
                        @csrf

                        <div class="attendance-form-row">
                            <div class="form-group">
                                <label for="niveau">
                                    <i class="fas fa-layer-group"></i> Nível
                                </label>
                                <select name="niveau" id="niveau" class="form-control" required>
                                    <option value="">Selecionar nível...</option>
                                    @foreach(['Maternelle', 'Elementaire', 'College', 'Lycee'] as $niveau)
                                        <option value="{{ $niveau }}"
                                            {{ old('niveau') === $niveau ? 'selected' : '' }}>
                                            {{ $niveau }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="classe_id">
                                    <i class="fas fa-users"></i> Turma
                                </label>
                                <select name="classe_id" id="classe_id"
                                        class="form-control" required disabled>
                                    <option value="">Escolha primeiro o nível</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="matiere_id">
                                    <i class="fas fa-book"></i> Disciplina
                                </label>
                                <select name="matiere_id" id="matiere_id"
                                        class="form-control" required disabled>
                                    <option value="">Escolha primeiro o nível</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="teacher">
                                    <i class="fas fa-user-tie"></i> Professor
                                </label>
                                <input type="text" id="teacher"
                                       class="form-control teacher-control"
                                       value="{{ trim((Auth::user()->firstname ?? '') . ' ' . (Auth::user()->lastname ?? '')) }}"
                                       readonly>
                                <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                            </div>
                        </div>

                        <div class="attendance-form-row row-small">
                            <div class="form-group">
                                <label for="lesson_number">
                                    <i class="fas fa-list-ol"></i> Nº Aula
                                </label>
                                <input type="number" id="lesson_number" name="lesson_number"
                                       class="form-control" min="1"
                                       value="{{ old('lesson_number', 1) }}"
                                       placeholder="Ex.: 1" required>
                            </div>

                            <div class="form-group">
                                <label for="attendance_date">
                                    <i class="fas fa-calendar-alt"></i> Data
                                </label>
                                <input type="date" id="attendance_date" name="attendance_date"
                                       class="form-control"
                                       value="{{ old('attendance_date', now()->format('Y-m-d')) }}"
                                       required>
                            </div>
                        </div>

                        <div class="info-bar">
                            <div id="studentCounter" aria-live="polite">
                                <i class="fas fa-users"></i>
                                Total de alunos: 0
                            </div>

                            <div class="attendance-actions">
                                <button type="button" class="attendance-btn btn-success"
                                        id="presentes">
                                    <i class="fas fa-user-check"></i> Presentes
                                </button>
                                <button type="button" class="attendance-btn btn-danger"
                                        id="faltas">
                                    <i class="fas fa-user-times"></i> Faltas
                                </button>
                                <button type="button" class="attendance-btn btn-warning"
                                        id="atrasados">
                                    <i class="fas fa-clock"></i> Atrasados
                                </button>
                                <button type="button" class="attendance-btn btn-info"
                                        id="justificadas">
                                    <i class="fas fa-file-alt"></i> Justificadas
                                </button>
                            </div>
                        </div>

                        <hr class="attendance-divider">

                        <div class="table-wrapper">
                            <div class="table-responsive">
                                <table class="attendance-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="student-column">Aluno</th>
                                            <th title="Presente">P</th>
                                            <th title="Falta">F</th>
                                            <th title="Atrasado">A</th>
                                            <th title="Justificada">J</th>
                                            <th class="observation-column">Observações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="studentsTable">
                                        <tr>
                                            <td colspan="7" class="empty-state">
                                                <i class="fas fa-users"></i>
                                                <p class="empty-state-title">
                                                    Selecione um nível e uma turma para carregar os alunos.
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="save-container">
                            <div class="save-info">
                                <i class="fas fa-info-circle"></i>
                                Confirme a data, a aula e o estado de cada aluno antes de guardar.
                            </div>

                            <div class="save-actions">
                                <a href="{{ Route::has('attendance.index') ? route('attendance.index') : url('/attendance') }}"
                                   class="btn-cancel">
                                    <i class="fas fa-arrow-left"></i> Voltar
                                </a>

                                <button type="submit" class="btn-save" id="saveButton" disabled>
                                    <i class="fas fa-save"></i> Guardar Assiduidade
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </fieldset>
    </div>

    <script>
        const oldClasse = @json(old('classe_id'));
        const oldMatiere = @json(old('matiere_id'));
        const oldAttendances = @json(old('attendances', []));

        const niveauSelect = document.getElementById('niveau');
        const classeSelect = document.getElementById('classe_id');
        const matiereSelect = document.getElementById('matiere_id');
        const studentsTable = document.getElementById('studentsTable');
        const studentCounter = document.getElementById('studentCounter');
        const attendanceForm = document.getElementById('attendanceForm');
        const saveButton = document.getElementById('saveButton');

        const endpoints = {
            classes: "{{ url('/attendance/classes-by-niveau') }}/",
            matieres: "{{ url('/attendance/matieres-by-niveau') }}/",
            eleves: "{{ url('/attendance/eleves-by-classe') }}/"
        };

        function toggleMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            if (sidebar) sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        }

        function toggleSubmenu(element) {
            if (!element) return;

            element.classList.toggle('open');

            const submenu = element.nextElementSibling;
            if (submenu) {
                submenu.style.display =
                    submenu.style.display === 'flex' ? 'none' : 'flex';
            }
        }

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function fetchJson(url) {
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Erro HTTP: ' + response.status);
            }

            return response.json();
        }

        function showEmptyState(message, icon = 'fa-users') {
            studentsTable.innerHTML = `
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="fas ${icon}"></i>
                        <p class="empty-state-title">${escapeHtml(message)}</p>
                    </td>
                </tr>`;

            studentCounter.innerHTML =
                '<i class="fas fa-users"></i> Total de alunos: 0';

            saveButton.disabled = true;
        }

        function showLoading(message) {
            showEmptyState(message, 'fa-spinner fa-spin');
        }

        function getStudentName(student) {
            const first = student.nome ??
                student.firstname ??
                student.first_name ??
                student.name ??
                student.full_name ??
                'Aluno';

            const last = student.apelido ??
                student.lastname ??
                student.last_name ??
                '';

            return [first, last].filter(Boolean).join(' ').trim();
        }

        function getOldAttendance(studentId) {
            if (!Array.isArray(oldAttendances)) return null;

            return oldAttendances.find(item =>
                String(item.eleve_id ?? '') === String(studentId)
            ) || null;
        }

        function createStudentRow(student, index) {
            const studentId = student.id;
            const old = getOldAttendance(studentId);
            const status = old?.status ?? '';
            const remarks = old?.remarks ?? '';

            const row = document.createElement('tr');
            const statuses = [
                { value: 'present', label: 'Presente' },
                { value: 'absent', label: 'Falta' },
                { value: 'late', label: 'Atrasado' },
                { value: 'justified', label: 'Justificada' }
            ];

            const statusCells = statuses.map(item => `
                <td>
                    <input type="radio"
                           name="attendances[${index}][status]"
                           value="${item.value}"
                           ${status === item.value ? 'checked' : ''}
                           required
                           aria-label="${item.label}">
                </td>
            `).join('');

            row.innerHTML = `
                <td><span class="student-number">${index + 1}</span></td>
                <td class="student-name">${escapeHtml(getStudentName(student))}</td>
                ${statusCells}
                <td>
                    <input type="hidden"
                           name="attendances[${index}][eleve_id]"
                           value="${escapeHtml(studentId)}">
                    <input type="text"
                           name="attendances[${index}][remarks]"
                           value="${escapeHtml(remarks)}"
                           maxlength="1000"
                           placeholder="Observações..."
                           autocomplete="off">
                </td>`;

            return row;
        }

        function updateCounters() {
            const checked = status => document.querySelectorAll(
                `#studentsTable input[type="radio"][value="${status}"]:checked`
            ).length;

            const total = studentsTable.querySelectorAll(
                'input[type="radio"][value="present"]'
            ).length;

            studentCounter.innerHTML = `
                <i class="fas fa-users"></i>
                Total: ${total}
                | Presentes: ${checked('present')}
                | Faltas: ${checked('absent')}
                | Atrasados: ${checked('late')}
                | Justificadas: ${checked('justified')}
            `;

            saveButton.disabled = total === 0;
        }

        async function loadClasses(niveau, selectedId = null) {
            classeSelect.disabled = true;
            classeSelect.innerHTML =
                '<option value="">A carregar turmas...</option>';

            if (!niveau) {
                classeSelect.innerHTML =
                    '<option value="">Escolha primeiro o nível</option>';
                return;
            }

            try {
                const data = await fetchJson(
                    endpoints.classes + encodeURIComponent(niveau)
                );

                classeSelect.innerHTML =
                    '<option value="">Selecionar turma...</option>';

                if (!Array.isArray(data) || data.length === 0) {
                    classeSelect.innerHTML =
                        '<option value="">Nenhuma turma encontrada</option>';
                    return;
                }

                data.forEach(classe => {
                    const option = document.createElement('option');
                    option.value = classe.id;
                    option.textContent = classe.code ??
                        classe.name ??
                        classe.nome ??
                        classe.designation ??
                        'Turma';

                    if (selectedId != null &&
                        String(classe.id) === String(selectedId)) {
                        option.selected = true;
                    }

                    classeSelect.appendChild(option);
                });

                classeSelect.disabled = false;
            } catch (error) {
                console.error('Erro ao carregar turmas:', error);
                classeSelect.innerHTML =
                    '<option value="">Erro ao carregar turmas</option>';
            }
        }

        async function loadMatieres(niveau, selectedId = null) {
            matiereSelect.disabled = true;
            matiereSelect.innerHTML =
                '<option value="">A carregar disciplinas...</option>';

            if (!niveau) {
                matiereSelect.innerHTML =
                    '<option value="">Escolha primeiro o nível</option>';
                return;
            }

            try {
                const data = await fetchJson(
                    endpoints.matieres + encodeURIComponent(niveau)
                );

                matiereSelect.innerHTML =
                    '<option value="">Selecionar disciplina...</option>';

                if (!Array.isArray(data) || data.length === 0) {
                    matiereSelect.innerHTML =
                        '<option value="">Nenhuma disciplina encontrada</option>';
                    return;
                }

                data.forEach(matiere => {
                    const option = document.createElement('option');
                    option.value = matiere.id;
                    option.textContent = matiere.name ??
                        matiere.nome ??
                        matiere.designation ??
                        matiere.title ??
                        'Disciplina';

                    if (selectedId != null &&
                        String(matiere.id) === String(selectedId)) {
                        option.selected = true;
                    }

                    matiereSelect.appendChild(option);
                });

                matiereSelect.disabled = false;
            } catch (error) {
                console.error('Erro ao carregar disciplinas:', error);
                matiereSelect.innerHTML =
                    '<option value="">Erro ao carregar disciplinas</option>';
            }
        }

        async function loadStudents(classeId) {
            if (!classeId) {
                showEmptyState('Selecione uma turma para carregar os alunos.');
                return;
            }

            showLoading('A carregar alunos da turma...');

            try {
                const data = await fetchJson(
                    endpoints.eleves + encodeURIComponent(classeId)
                );

                if (!Array.isArray(data)) {
                    throw new Error('Resposta inválida do servidor.');
                }

                studentsTable.innerHTML = '';

                if (data.length === 0) {
                    showEmptyState(
                        'Nenhum aluno encontrado nesta turma.',
                        'fa-user-slash'
                    );
                    return;
                }

                data.forEach((student, index) => {
                    studentsTable.appendChild(createStudentRow(student, index));
                });

                updateCounters();
            } catch (error) {
                console.error('Erro ao carregar alunos:', error);
                showEmptyState(
                    'Não foi possível carregar os alunos. Tente novamente.',
                    'fa-exclamation-triangle'
                );
            }
        }

        function markAll(status) {
            document.querySelectorAll(
                '#studentsTable input[type="radio"][value="' + status + '"]'
            ).forEach(radio => {
                radio.checked = true;
            });

            updateCounters();
        }

        document.getElementById('presentes').addEventListener(
            'click', () => markAll('present')
        );
        document.getElementById('faltas').addEventListener(
            'click', () => markAll('absent')
        );
        document.getElementById('atrasados').addEventListener(
            'click', () => markAll('late')
        );
        document.getElementById('justificadas').addEventListener(
            'click', () => markAll('justified')
        );

        niveauSelect.addEventListener('change', async function () {
            showEmptyState('Selecione uma turma para carregar os alunos.');

            await Promise.all([
                loadClasses(this.value),
                loadMatieres(this.value)
            ]);
        });

        classeSelect.addEventListener('change', function () {
            loadStudents(this.value);
        });

        document.addEventListener('change', function (event) {
            if (event.target.matches(
                '#studentsTable input[type="radio"]'
            )) {
                updateCounters();
            }
        });

        attendanceForm.addEventListener('submit', function (event) {
            const total = studentsTable.querySelectorAll(
                'input[type="radio"][value="present"]'
            ).length;

            const selected = studentsTable.querySelectorAll(
                'input[type="radio"]:checked'
            ).length;

            if (total === 0 || selected !== total) {
                event.preventDefault();
                alert('Selecione uma opção de assiduidade para cada aluno.');
                return;
            }

            saveButton.disabled = true;
            saveButton.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> A guardar...';
        });

        document.addEventListener('DOMContentLoaded', async function () {
            const niveau = niveauSelect.value;

            if (!niveau) {
                showEmptyState(
                    'Selecione um nível e uma turma para carregar os alunos.'
                );
                return;
            }

            await Promise.all([
                loadClasses(niveau, oldClasse),
                loadMatieres(niveau, oldMatiere)
            ]);

            if (oldClasse) {
                await loadStudents(oldClasse);
            }
        });
    </script>
</body>
</html>
