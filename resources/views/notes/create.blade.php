<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lançar Notas</title>

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/style1.css') }}"
    >

    <link
        rel="icon"
        href="{{ asset('img/books.png') }}"
    >


    <style>

        /* =====================================================
           TOAST
        ===================================================== */

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;

            background: #38a169;
            color: white;

            padding: 15px 25px;

            border-radius: 8px;

            font-weight: bold;

            box-shadow:
                0 5px 15px rgba(0,0,0,0.2);

            z-index: 9999;

            opacity: 0;

            transform: translateY(-20px);

            animation:
                slideIn 0.5s forwards,
                fadeOut 0.5s 5s forwards;
        }


        @keyframes slideIn {

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        @keyframes fadeOut {

            to {
                opacity: 0;
                transform: translateY(-20px);
            }

        }


        /* =====================================================
           CONTAINER
        ===================================================== */

        .notas-wrapper {
            width: 100%;
        }


        /* =====================================================
           GRID DOS FILTROS
        ===================================================== */

        .filters-grid {

            display: grid;

            grid-template-columns:
                repeat(2, minmax(250px, 1fr));

            gap: 20px;

            margin-bottom: 25px;

        }


        .form-group {

            display: flex;

            flex-direction: column;

        }


        .form-group label {

            font-weight: bold;

            margin-bottom: 7px;

            color: #333;

        }


        .form-control {

            width: 100%;

            padding: 10px 12px;

            border: 1px solid #ccc;

            border-radius: 6px;

            font-size: 15px;

            box-sizing: border-box;

            background: #fff;

        }


        .form-control:focus {

            border-color: #2563eb;

            outline: none;

            box-shadow:
                0 0 0 2px rgba(37,99,235,0.1);

        }


        .form-control:disabled {

            background: #f1f5f9;

            cursor: not-allowed;

        }


        /* =====================================================
           SEÇÃO ALUNOS
        ===================================================== */

        .students-section {

            margin-top: 30px;

        }


        .students-title {

            display: flex;

            align-items: center;

            gap: 8px;

            color: #2563eb;

            font-size: 18px;

            font-weight: bold;

            margin-bottom: 15px;

        }


        .students-info {

            background: #eff6ff;

            border-left: 4px solid #2563eb;

            padding: 12px 15px;

            margin-bottom: 15px;

            border-radius: 4px;

            color: #334155;

            font-size: 14px;

        }


        /* =====================================================
           TABELA
        ===================================================== */

        .students-table-wrapper {

            width: 100%;

            overflow-x: auto;

        }


        .students-table {

            width: 100%;

            border-collapse: collapse;

            background: white;

            min-width: 850px;

        }


        .students-table th {

            background: #2563eb;

            color: white;

            padding: 12px;

            text-align: left;

            border: 1px solid #ddd;

            font-size: 14px;

        }


        .students-table td {

            padding: 10px;

            border: 1px solid #ddd;

            vertical-align: middle;

        }


        .students-table tbody tr:nth-child(even) {

            background: #f8fafc;

        }


        .students-table tbody tr:hover {

            background: #eef4ff;

        }


        .student-number {

            width: 55px;

            text-align: center;

        }


        .student-name {

            min-width: 280px;

            font-weight: 600;

        }


        .student-name-container {

            display: flex;

            align-items: center;

            gap: 10px;

        }


        .student-icon {

            width: 35px;

            height: 35px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #e0ecff;

            color: #2563eb;

            border-radius: 50%;

        }


        .nota-input {

            width: 110px;

        }


        .observacao-input {

            min-width: 280px;

        }


        /* =====================================================
           CONTADOR
        ===================================================== */

        .notes-counter {

            margin-top: 15px;

            font-weight: bold;

            color: #475569;

        }


        .notes-counter span {

            color: #2563eb;

        }


        /* =====================================================
           LOADING
        ===================================================== */

        .loading {

            text-align: center;

            padding: 30px;

            color: #2563eb;

            font-weight: bold;

        }


        .loading i {

            margin-right: 8px;

        }


        /* =====================================================
           MENSAGEM VAZIA
        ===================================================== */

        .empty-message {

            padding: 20px;

            background: #f8fafc;

            border: 1px solid #ddd;

            border-radius: 6px;

            text-align: center;

            color: #666;

            margin-top: 15px;

        }


        .error-message {

            padding: 15px;

            background: #fff5f5;

            border: 1px solid #feb2b2;

            border-radius: 6px;

            color: #c53030;

            margin-top: 15px;

        }


        /* =====================================================
           BOTÃO
        ===================================================== */

        .actions {

            display: flex;

            justify-content: flex-end;

            margin-top: 25px;

        }


        .btn-save {

            padding: 12px 30px;

            border: none;

            border-radius: 6px;

            background: #2563eb;

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;

        }


        .btn-save:hover {

            background: #1d4ed8;

        }


        .btn-save:disabled {

            background: #94a3b8;

            cursor: not-allowed;

        }


        /* =====================================================
           RESPONSIVO
        ===================================================== */

        @media (max-width: 768px) {

            .filters-grid {

                grid-template-columns: 1fr;

            }


            .students-table {

                min-width: 850px;

            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     NAVBAR
========================================================= -->

<div class="navbar">

    <div
        class="menu-toggle"
        onclick="toggleMenu()"
    >
        ☰
    </div>


    <div class="logo">

        <img
            src="{{ asset('img/logo.png') }}"
            alt="Logo"
        >

    </div>

</div>



<!-- =========================================================
     SIDEBAR
========================================================= -->

@include('partials.sidebargestacad')



<!-- =========================================================
     CONTEÚDO
========================================================= -->

<div class="main-content">

    <fieldset
        style="
            border-top: 1px solid blue;
            border-bottom: 1px solid blue;
            border-left: none;
            border-right: none;
        "
    >


        <legend style="text-align:center;">

            <h4 style="color:blue;">

                LANÇAR NOTAS

            </h4>

        </legend>



        <div class="container notas-wrapper">


            <!-- =================================================
                 IMAGEM
            ================================================= -->

            <div class="form-image">

                <img
                    src="{{ asset('img/ajouter.png') }}"
                    alt="Adicionar"
                    style="
                        height:50px;
                        margin-left:40px;
                    "
                >

            </div>



            <!-- =================================================
                 FORMULÁRIO
            ================================================= -->

            <div class="form-container">


                <!-- =================================================
                     SUCESSO
                ================================================= -->

                @if(session('success'))

                    <div
                        id="toast-success"
                        class="toast"
                    >

                        ✅

                        {{ session('success') }}

                    </div>

                @endif



                <!-- =================================================
                     ERROS
                ================================================= -->

                @if ($errors->any())

                    <div
                        style="
                            color:red;
                            margin-bottom:15px;
                            background:#fff5f5;
                            border:1px solid #feb2b2;
                            padding:12px;
                            border-radius:6px;
                        "
                    >

                        <strong>
                            Existem erros:
                        </strong>

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif



                <!-- =================================================
                     FORM
                ================================================= -->

                <form
                    action="{{ route('notes.store') }}"
                    method="POST"
                    id="notesForm"
                >

                    @csrf



                    <!-- =================================================
                         DADOS GERAIS
                    ================================================= -->

                    <div class="filters-grid">


                        <!-- ================================
                             NÍVEL
                        ================================= -->

                        <div class="form-group">

                            <label for="niveau">

                                Nível

                            </label>


                            <select
                                name="niveau"
                                id="niveau"
                                class="form-control"
                                required
                            >

                                <option value="">

                                    Escolher nível...

                                </option>


                                <option value="Maternelle">

                                    Maternelle

                                </option>


                                <option value="Elementaire">

                                    Elementaire

                                </option>


                                <option value="College">

                                    College

                                </option>


                                <option value="Lycee">

                                    Lycee

                                </option>

                            </select>

                        </div>



                        <!-- ================================
                             CLASSE
                        ================================= -->

                        <div class="form-group">

                            <label for="classe_id">

                                Classe

                            </label>


                            <select name="classe_id" id="classe_id" class="form-control" required >

                                <option value=""> Escolher classe... </option>

                                @foreach($classes as $classe)
                                    @if($classe)
                                        <option value="{{ $classe->id }}">
                                            {{ $classe->code }}
                                        </option>
                                    @endif
                                @endforeach

                            </select>

                        </div>



                        <!-- ================================
                             MATÉRIA
                        ================================= -->

                        <div class="form-group">

                            <label for="matiere_id">

                                Matéria

                            </label>


                            <select
                                name="matiere_id"
                                id="matiere_id"
                                class="form-control"
                                required
                            >

                                <option value="">

                                    Escolher nível primeiro...

                                </option>

                            </select>

                        </div>



                        <!-- ================================
                             PROFESSOR
                        ================================= -->

                       <div class="form-group">
                            <label>Professor</label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ Auth::user()->firstname }} {{ Auth::user()->lastname }}"
                                readonly
                            >

                            <input
                                type="hidden"
                                name="professor_id"
                                value="{{ Auth::id() }}"
                            >
                        </div>

                        <!-- ================================
                             TRIMESTRE
                        ================================= -->

                        <div class="form-group">

                            <label for="trimestre">

                                Trimestre

                            </label>


                            <select
                                name="trimestre"
                                id="trimestre"
                                class="form-control"
                                required
                            >

                                <option value="">

                                    Escolher trimestre...

                                </option>


                                <option value="1">

                                    1º Trimestre

                                </option>


                                <option value="2">

                                    2º Trimestre

                                </option>


                                <option value="3">

                                    3º Trimestre

                                </option>

                            </select>

                        </div>



                        <!-- ================================
                             ANO LETIVO
                        ================================= -->

                        <div class="form-group">

                            <label for="ano_letivo">

                                Ano Letivo

                            </label>


                            <input
                                type="text"
                                name="ano_letivo"
                                id="ano_letivo"
                                class="form-control"
                                placeholder="2025/2026"
                                value="{{ old('ano_letivo') }}"
                                required
                            >

                        </div>


                    </div>



                    <!-- =================================================
                         LISTA DE ALUNOS
                    ================================================= -->

                    <div
                        id="studentsSection"
                        class="students-section"
                        style="display:none;"
                    >


                        <!-- TÍTULO -->

                        <div class="students-title">

                            <i class="fas fa-users"></i>

                            Alunos da classe

                        </div>



                        <!-- INFORMAÇÃO -->

                        <div class="students-info">

                            <i class="fas fa-info-circle"></i>

                            Preencha apenas as notas dos alunos que deseja
                            avaliar. Os alunos sem nota serão ignorados.
                            <strong>Pelo menos uma nota deve ser preenchida.</strong>

                        </div>



                        <!-- LOADING -->

                        <div
                            id="studentsLoading"
                            class="loading"
                            style="display:none;"
                        >

                            <i class="fas fa-spinner fa-spin"></i>

                            Carregando alunos...

                        </div>



                        <!-- =================================================
                             TABELA
                        ================================================= -->

                        <div
                            id="studentsTableWrapper"
                            class="students-table-wrapper"
                            style="display:none;"
                        >

                            <table class="students-table">


                                <thead>

                                    <tr>

                                        <th
                                            class="student-number"
                                        >
                                            Nº
                                        </th>


                                        <th>
                                            Aluno
                                        </th>


                                        <th>
                                            Nota
                                        </th>


                                        <th>
                                            Observação
                                        </th>

                                    </tr>

                                </thead>



                                <tbody
                                    id="studentsTableBody"
                                >

                                </tbody>


                            </table>



                            <!-- CONTADOR -->

                            <div
                                id="notesCounter"
                                class="notes-counter"
                            >

                                Notas preenchidas:

                                <span id="notesCount">
                                    0
                                </span>

                            </div>



                            <!-- BOTÃO -->

                            <div class="actions">

                                <button
                                    type="submit"
                                    class="btn-save"
                                    id="saveButton"
                                >

                                    <i class="fas fa-save"></i>

                                    Guardar notas

                                </button>

                            </div>


                        </div>



                        <!-- =================================================
                             SEM ALUNOS
                        ================================================= -->

                        <div
                            id="noStudents"
                            class="empty-message"
                            style="display:none;"
                        >

                            <i class="fas fa-info-circle"></i>

                            Não existem alunos nesta classe.

                        </div>



                        <!-- =================================================
                             ERRO AJAX
                        ================================================= -->

                        <div
                            id="studentsError"
                            class="error-message"
                            style="display:none;"
                        >

                            <i class="fas fa-exclamation-triangle"></i>

                            Não foi possível carregar os alunos.

                        </div>


                    </div>


                </form>


            </div>

        </div>


    </fieldset>

</div>



<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>


/* =========================================================
   MENU
========================================================= */

function toggleMenu() {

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



function toggleSubmenu(element) {

    element.classList.toggle('open');


    const submenu =
        element.nextElementSibling;


    if (!submenu) {

        return;

    }


    submenu.style.display =
        submenu.style.display === 'flex'
            ? 'none'
            : 'flex';

}



/* =========================================================
   ELEMENTOS
========================================================= */

const niveauSelect =
    document.getElementById('niveau');


const classeSelect =
    document.getElementById('classe_id');


const matiereSelect =
    document.getElementById('matiere_id');


const studentsSection =
    document.getElementById('studentsSection');


const studentsLoading =
    document.getElementById('studentsLoading');


const studentsTableWrapper =
    document.getElementById('studentsTableWrapper');


const studentsTableBody =
    document.getElementById('studentsTableBody');


const noStudents =
    document.getElementById('noStudents');


const studentsError =
    document.getElementById('studentsError');


const notesCount =
    document.getElementById('notesCount');


const notesForm =
    document.getElementById('notesForm');


const saveButton =
    document.getElementById('saveButton');



/* =========================================================
   NÍVEL → MATÉRIAS
========================================================= */

classeSelect.addEventListener(
    'change',
    function () {

        const classeId = this.value;

        matiereSelect.innerHTML =
            '<option value="">Carregando...</option>';

        if (!classeId) {

            matiereSelect.innerHTML =
                '<option value="">Escolher classe primeiro...</option>';

            return;
        }

        fetch(
            '/matieres-by-classe/' +
            classeId
        )
        .then(response => response.json())
        .then(data => {

            matiereSelect.innerHTML =
                '<option value="">Escolher matéria...</option>';

            data.forEach(function(matiere) {

                matiereSelect.innerHTML += `
                    <option value="${matiere.id}">
                        ${matiere.name}
                    </option>
                `;
            });

        });
    }
);


/* =========================================================
   CLASSE → ALUNOS
========================================================= */

classeSelect.addEventListener(
    'change',
    function () {


        const classeId =
            this.value;


        /*
         * Limpar estado
         */

        studentsTableBody.innerHTML =
            '';

        studentsTableWrapper.style.display =
            'none';

        noStudents.style.display =
            'none';

        studentsError.style.display =
            'none';


        /*
         * Se não selecionou classe
         */

        if (!classeId) {

            studentsSection.style.display =
                'none';

            return;

        }


        /*
         * Mostrar seção
         */

        studentsSection.style.display =
            'block';


        /*
         * Mostrar loading
         */

        studentsLoading.style.display =
            'block';


        /*
         * Buscar alunos
         */

        fetch(
            '/eleves-by-classe/' +
            encodeURIComponent(classeId)
        )

        .then(function(response) {

            if (!response.ok) {

                throw new Error(
                    'Erro HTTP: ' +
                    response.status
                );

            }

            return response.json();

        })

        .then(function(data) {


            /*
             * Esconder loading
             */

            studentsLoading.style.display =
                'none';


            /*
             * Verificar alunos
             */

            if (
                !data ||
                data.length === 0
            ) {

                noStudents.style.display =
                    'block';

                return;

            }


            /*
             * Criar linhas
             */

            data.forEach(
                function(eleve, index) {


                    /*
                     * Nome
                     */

                    const nome =
                        (
                            (eleve.nome ?? '') +
                            ' ' +
                            (eleve.apelido ?? '')
                        ).trim();


                    /*
                     * TR
                     */

                    const row =
                        document.createElement('tr');


                    /*
                     * Número
                     */

                    const numberCell =
                        document.createElement('td');


                    numberCell.className =
                        'student-number';


                    numberCell.textContent =
                        index + 1;



                    /*
                     * Nome
                     */

                    const nameCell =
                        document.createElement('td');


                    nameCell.className =
                        'student-name';


                    const nameContainer =
                        document.createElement('div');


                    nameContainer.className =
                        'student-name-container';


                    const icon =
                        document.createElement('div');


                    icon.className =
                        'student-icon';


                    icon.innerHTML =
                        '<i class="fas fa-user"></i>';


                    const nameText =
                        document.createElement('span');


                    nameText.textContent =
                        nome || 'Aluno';


                    nameContainer.appendChild(
                        icon
                    );


                    nameContainer.appendChild(
                        nameText
                    );


                    nameCell.appendChild(
                        nameContainer
                    );



                    /*
                     * CÉLULA NOTA
                     */

                    const notaCell =
                        document.createElement('td');


                    /*
                     * ID DO ALUNO
                     */

                    const alunoIdInput =
                        document.createElement('input');


                    alunoIdInput.type =
                        'hidden';


                    alunoIdInput.name =
                        `notas[${index}][eleve_id]`;


                    alunoIdInput.value =
                        eleve.id;


                    /*
                     * INPUT NOTA
                     */

                    const notaInput =
                        document.createElement('input');


                    notaInput.type =
                        'number';


                    notaInput.step =
                        '0.01';


                    notaInput.min =
                        '0';


                    notaInput.max =
                        '20';


                    notaInput.name =
                        `notas[${index}][nota]`;


                    notaInput.className =
                        'form-control nota-input';


                    notaInput.placeholder =
                        '0 - 20';


                    /*
                     * IMPORTANTE:
                     *
                     * NÃO é required.
                     *
                     * O professor pode deixar
                     * esta nota vazia.
                     */

                    notaInput.required =
                        false;


                    /*
                     * Atualizar contador
                     */

                    notaInput.addEventListener(
                        'input',
                        updateNotesCounter
                    );


                    /*
                     * Adicionar
                     */

                    notaCell.appendChild(
                        alunoIdInput
                    );


                    notaCell.appendChild(
                        notaInput
                    );



                    /*
                     * OBSERVAÇÃO
                     */

                    const observationCell =
                        document.createElement('td');


                    const observationInput =
                        document.createElement('input');


                    observationInput.type =
                        'text';


                    observationInput.name =
                        `notas[${index}][observacao]`;


                    observationInput.className =
                        'form-control observacao-input';


                    observationInput.placeholder =
                        'Observação opcional';


                    observationInput.required =
                        false;


                    observationCell.appendChild(
                        observationInput
                    );



                    /*
                     * Adicionar células
                     */

                    row.appendChild(
                        numberCell
                    );


                    row.appendChild(
                        nameCell
                    );


                    row.appendChild(
                        notaCell
                    );


                    row.appendChild(
                        observationCell
                    );


                    /*
                     * Adicionar linha
                     */

                    studentsTableBody.appendChild(
                        row
                    );

                }
            );


            /*
             * Mostrar tabela
             */

            studentsTableWrapper.style.display =
                'block';


            /*
             * Atualizar contador
             */

            updateNotesCounter();

        })

        .catch(function(error) {

            console.error(error);


            /*
             * Esconder loading
             */

            studentsLoading.style.display =
                'none';


            /*
             * Mostrar erro

             */

            studentsError.style.display =
                'block';

        });

    }
);



/* =========================================================
   CONTADOR DE NOTAS
========================================================= */

function updateNotesCounter() {


    const inputs =
        document.querySelectorAll(
            '.nota-input'
        );


    let count =
        0;


    inputs.forEach(function(input) {

        if (
            input.value.trim() !== ''
        ) {

            count++;

        }

    });


    notesCount.textContent =
        count;

}



/* =========================================================
   VALIDAR FORMULÁRIO
========================================================= */

notesForm.addEventListener(
    'submit',
    function(event) {


        /*
         * Buscar todos os inputs
         */

        const notaInputs =
            document.querySelectorAll(
                '.nota-input'
            );


        /*
         * Não existem alunos
         */

        if (notaInputs.length === 0) {

            event.preventDefault();


            alert(
                'Escolha uma classe com alunos.'
            );


            return;

        }


        /*
         * Contadores
         */

        let quantidadeNotas =
            0;


        let notasValidas =
            true;



        /*
         * Validar cada nota
         */

        notaInputs.forEach(
            function(input) {


                const valor =
                    input.value.trim();


                /*
                 * VAZIO É PERMITIDO
                 */

                if (valor === '') {

                    input.style.borderColor =
                        '';

                    return;

                }


                /*
                 * Existe nota
                 */

                quantidadeNotas++;


                /*
                 * Converter
                 */

                const nota =
                    parseFloat(valor);


                /*
                 * Validar
                 */

                if (
                    isNaN(nota) ||
                    nota < 0 ||
                    nota > 20
                ) {

                    notasValidas =
                        false;


                    input.style.borderColor =
                        'red';

                } else {

                    input.style.borderColor =
                        '';

                }

            }
        );



        /*
         * REGRA PRINCIPAL:
         *
         * PELO MENOS UMA NOTA
         */

        if (
            quantidadeNotas === 0
        ) {

            event.preventDefault();


            alert(
                'Insira pelo menos uma nota antes de guardar.'
            );


            return;

        }



        /*
         * Alguma nota inválida
         */

        if (!notasValidas) {

            event.preventDefault();


            alert(
                'As notas devem estar entre 0 e 20.'
            );


            return;

        }



        /*
         * Impedir duplo clique
         */

        saveButton.disabled =
            true;


        saveButton.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> A guardar...';

    }
);



/* =========================================================
   TOAST
========================================================= */

setTimeout(
    function() {


        const toast =
            document.getElementById(
                'toast-success'
            );


        if (toast) {

            toast.remove();

        }

    },
    6000
);


</script>


</body>

</html>
