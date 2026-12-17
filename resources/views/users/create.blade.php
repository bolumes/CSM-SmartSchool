
<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool - Criar Utilizador</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="icon" href="{{ asset('img/books.png') }}">

    <style>
        .student-form,
        .user-form {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 18px;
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
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #bbb;
            border-radius: 5px;
            font-size: 15px;
            background-color: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #1c359d;
            box-shadow: 0 0 0 2px rgba(28, 53, 157, 0.10);
        }

        .matricula-readonly {
            background-color: #eeeeee !important;
            color: #1c359d !important;
            font-weight: bold;
            letter-spacing: 1px;
            cursor: not-allowed;
        }

        .form-actions {
            margin-top: 25px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-save {
            background: #1c359d;
            color: white;
            border: none;
            padding: 11px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-save:hover {
            background: #142778;
        }

        .btn-cancel {
            text-decoration: none;
            background: #777;
            color: white;
            padding: 11px 20px;
            border-radius: 5px;
        }

        .btn-cancel:hover {
            background: #555;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #38a169;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            animation: slideIn 0.5s forwards, fadeOut 0.5s 5s forwards;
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

        .error-box {
            background: #ffeaea;
            border-left: 4px solid #dc3545;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #a00000;
        }

        .error-box ul {
            margin: 8px 0 0 20px;
        }

        .error-box li {
            margin-bottom: 4px;
        }

        @media (max-width: 700px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-save,
            .btn-cancel {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="menu-toggle" onclick="toggleMenu()">☰</div>
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="CSM-SmartSchool">
        </div>
    </div>

    <!-- SIDEBAR -->
    @include('partials.sidebarsettings')

    <div class="main-content">

        @php
            $currentUserFunction = optional(Auth::user())->function;

            $allowedFunctions = match ($currentUserFunction) {
                'Admin' => [
                    'Admin', 'Direction', 'Se_Direction',
                    'Se_Administratif', 'Se_Financier', 'Se_Pedagogique',
                    'Professeur', 'Parent', 'Eleve',
                ],

                'Direction' => [
                    'Se_Direction', 'Se_Administratif',
                    'Se_Financier', 'Professeur', 'Parent', 'Eleve',
                ],

                'Se_Administratif' => [
                    'Se_Direction', 'Se_Financier',
                    'Professeur', 'Parent', 'Eleve',
                ],

                'Se_Direction', 'Se_Financier' => [
                    'Parent', 'Eleve',
                ],

                default => [],
            };

            $functionNames = [
                'Admin' => 'Administrador',
                'Direction' => 'Diretor',
                'Se_Direction' => 'Secretário de Direção',
                'Se_Administratif' => 'Secretário Administrativo',
                'Se_Pedagogique' => 'Secretário Pedagógico',
                'Se_Financier' => 'Secretário Financeiro',
                'Professeur' => 'Professor',
                'Parent' => 'Encarregado de Educação',
                'Eleve' => 'Aluno',
            ];
        @endphp

        @if(count($allowedFunctions) === 0)

            <fieldset style="border: 2px solid #dc3545; border-radius: 8px; padding: 30px;">
                <legend style="text-align: center;">
                    <h3 style="color: #dc3545;">ACESSO NEGADO</h3>
                </legend>

                <div style="text-align: center; padding: 30px;">
                    <i class="fas fa-lock"
                       style="font-size: 50px; color: #dc3545; margin-bottom: 20px;"></i>
                    <p>Não possui permissão para criar utilizadores.</p>
                </div>
            </fieldset>

        @else

            <fieldset style="border-top: 1px solid blue; border-bottom: 1px solid blue; border-left: none; border-right: none;">
                <legend style="text-align: center;">
                    <h4 style="color: blue;">
                        <i class="fas fa-user-plus"></i>
                        CRIAR UTILIZADOR
                    </h4>
                </legend>

                <div class="container">

                    <div class="form-image"
                         style="text-align: center; margin-bottom: 20px;">
                        <img src="{{ asset('img/ajouter.png') }}"
                             alt="Adicionar utilizador"
                             style="height: 60px;">
                    </div>

                    <div class="form-container">

                        @if(session('success'))
                            <div id="toast-success" class="toast">
                                <i class="fas fa-check-circle"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="error-box">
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

                        <!-- SELEÇÃO DA FUNÇÃO -->
                        <div class="form-group" style="width: 100%; margin: 0 auto 25px;">
                            <label for="function">
                                Função <span style="color: red;">*</span>
                            </label>

                            <select class="form-control" id="function" required>
                                <option value="">-- Escolher função --</option>

                                @foreach($allowedFunctions as $function)
                                    <option value="{{ $function }}"
                                        {{ old('function') === $function ? 'selected' : '' }}>
                                        {{ $functionNames[$function] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>







                        <!-- A PARTE 2 CONTINUA AQUI -->






                        
                        <!-- FORMULÁRIO DOS OUTROS UTILIZADORES -->
                        <div id="formulario-utilizador" style="display: none;">

                            <form action="{{ route('users.store') }}"
                                  method="POST"
                                  id="form-utilizador"
                                  class="user-form">

                                @csrf

                                <input type="hidden"
                                       name="function"
                                       id="function-utilizador">

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="firstname">
                                            Nome <span style="color: red;">*</span>
                                        </label>
                                        <input type="text"
                                               name="firstname"
                                               id="firstname"
                                               class="form-control"
                                               value="{{ old('firstname') }}"
                                               required>
                                    </div>

                                    <div class="form-group">
                                        <label for="lastname">
                                            Apelido <span style="color: red;">*</span>
                                        </label>
                                        <input type="text"
                                               name="lastname"
                                               id="lastname"
                                               class="form-control"
                                               value="{{ old('lastname') }}"
                                               required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="telephone">Telefone</label>
                                        <input type="text"
                                               name="telephone"
                                               id="telephone"
                                               class="form-control"
                                               value="{{ old('telephone') }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="email">
                                            Email <span style="color: red;">*</span>
                                        </label>
                                        <input type="email"
                                               name="email"
                                               id="email"
                                               class="form-control"
                                               value="{{ old('email') }}"
                                               required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="address">Morada</label>
                                        <input type="text"
                                               name="address"
                                               id="address"
                                               class="form-control"
                                               value="{{ old('address') }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="password">
                                            Palavra-passe <span style="color: red;">*</span>
                                        </label>
                                        <input type="password"
                                               name="password"
                                               id="password"
                                               class="form-control"
                                               required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="password_confirmation">
                                            Confirmar Palavra-passe
                                            <span style="color: red;">*</span>
                                        </label>
                                        <input type="password"
                                               name="password_confirmation"
                                               id="password_confirmation"
                                               class="form-control"
                                               required>
                                    </div>

                                    <div class="form-group">
                                        <label for="description">Descrição</label>
                                        <textarea name="description"
                                                  id="description"
                                                  class="form-control"
                                                  rows="3">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-save">
                                        <i class="fas fa-save"></i>
                                        Enregistrer
                                    </button>
                                </div>

                            </form>
                        </div>







                        <!-- A PARTE 3 CONTINUA AQUI -->







                        
                        <!-- FORMULÁRIO ESPECÍFICO DO ALUNO -->
                        <div id="formulario-aluno" style="display: none;">

                            <form action="{{ route('eleves.store') }}"
                                  method="POST"
                                  id="form-aluno"
                                  class="student-form">

                                @csrf

                                <input type="hidden"
                                       name="function"
                                       value="Eleve">

                                <!-- LINHA 1: MATRÍCULA E NOME -->
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="matricula">
                                            Matrícula
                                        </label>
                                        <input type="text"
                                               name="matricula"
                                               id="matricula"
                                               class="form-control matricula-readonly"
                                               value="{{ $proximaMatricula ?? 'CSM001' }}"
                                               readonly>
                                    </div>

                                    <div class="form-group">
                                        <label for="nome">
                                            Nome <span style="color: red;">*</span>
                                        </label>
                                        <input type="text"
                                               name="nome"
                                               id="nome"
                                               class="form-control"
                                               value="{{ old('nome') }}"
                                               placeholder="Nome do aluno"
                                               required
                                               autofocus>
                                    </div>
                                </div>

                                <!-- LINHA 2: APELIDO E DATA DE NASCIMENTO -->
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="apelido">
                                            Apelido <span style="color: red;">*</span>
                                        </label>
                                        <input type="text"
                                               name="apelido"
                                               id="apelido"
                                               class="form-control"
                                               value="{{ old('apelido') }}"
                                               placeholder="Apelido do aluno"
                                               required>
                                    </div>

                                    <div class="form-group">
                                        <label for="data_nascimento">
                                            Data de Nascimento
                                            <span style="color: red;">*</span>
                                        </label>
                                        <input type="date"
                                               name="data_nascimento"
                                               id="data_nascimento"
                                               class="form-control"
                                               value="{{ old('data_nascimento') }}"
                                               required>
                                    </div>
                                </div>

                                <!-- LINHA 3: SEXO E ENDEREÇO -->
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="sexo">
                                            Sexo <span style="color: red;">*</span>
                                        </label>
                                        <select name="sexo"
                                                id="sexo"
                                                class="form-control"
                                                required>
                                            <option value="">-- Selecionar sexo --</option>
                                            <option value="Masculino"
                                                {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>
                                                Masculino
                                            </option>
                                            <option value="Feminino"
                                                {{ old('sexo') == 'Feminino' ? 'selected' : '' }}>
                                                Feminino
                                            </option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="endereco">Endereço</label>
                                        <input type="text"
                                               name="endereco"
                                               id="endereco"
                                               class="form-control"
                                               value="{{ old('endereco') }}"
                                               placeholder="Endereço do aluno">
                                    </div>
                                </div>

                                <!-- LINHA 4: TELEFONE E ENCARREGADO -->
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="telefone">Telefone</label>
                                        <input type="text"
                                               name="telefone"
                                               id="telefone"
                                               class="form-control"
                                               value="{{ old('telefone') }}"
                                               placeholder="Telefone">
                                    </div>

                                    <div class="form-group">
                                        <label for="email">
                                            Email <span style="color: red;">*</span>
                                        </label>
                                        <input type="email"
                                               name="email"
                                               id="email"
                                               class="form-control"
                                               value="{{ old('email') }}"
                                               required>
                                    </div>
                                    
                                </div>

                                 <!-- LINHA 4: SENHA E CONFIRMAR SENHA -->
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="password_confirmation">
                                            Palavra-passe
                                            <span style="color: red;">*</span>
                                        </label>
                                        <input type="password"
                                               name="password_confirmation"
                                               id="password_confirmation"
                                               class="form-control"
                                               required>
                                    </div>

                                    <div class="form-group">
                                        <label for="parent_id">
                                            Encarregado
                                            <span style="color: red;">*</span>
                                        </label>
                                        <select name="parent_id"
                                                id="parent_id"
                                                class="form-control"
                                                required>
                                            <option value="">
                                                -- Selecionar encarregado --
                                            </option>

                                            @foreach(($parents ?? collect()) as $parent)
                                                <option value="{{ $parent->id }}"
                                                    {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                                    {{ $parent->firstname }}
                                                    {{ $parent->lastname }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                
                                </div>


                                <!-- BOTÕES -->
                                <div class="form-actions">
                                    <button type="submit" class="btn-save">
                                        <i class="fas fa-save"></i>
                                        Cadastrar Aluno
                                    </button>

                                    <a href="{{ route('eleves.listeleves') }}"
                                       class="btn-cancel">
                                        <i class="fas fa-times"></i>
                                        Cancelar
                                    </a>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>
            </fieldset>

        @endif

    </div>








    <!-- A PARTE 4 CONTINUA AQUI -->







    
    <script>
        /* ABRIR / FECHAR SIDEBAR */
        function toggleMenu() {
            const sidebar = document.getElementById("sidebar");
            const overlay = document.getElementById("overlay");

            if (sidebar) {
                sidebar.classList.toggle("open");
            }

            if (overlay) {
                overlay.classList.toggle("active");
            }
        }

        /* ABRIR / FECHAR SUBMENU */
        function toggleSubmenu(element) {
            if (!element) {
                return;
            }

            element.classList.toggle("open");

            const submenu = element.nextElementSibling;

            if (submenu) {
                submenu.style.display =
                    submenu.style.display === "flex" ? "none" : "flex";
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            const functionSelect = document.getElementById("function");
            const userContainer = document.getElementById("formulario-utilizador");
            const studentContainer = document.getElementById("formulario-aluno");
            const userFunction = document.getElementById("function-utilizador");
            const overlay = document.getElementById("overlay");
            const sidebar = document.getElementById("sidebar");

            /* MOSTRAR O FORMULÁRIO CORRETO */
            function atualizarFormulario() {
                const funcao = functionSelect.value;
                const isStudent = funcao === "Eleve";
                const isUser = funcao !== "" && !isStudent;

                userContainer.style.display = isUser ? "" : "none";
                studentContainer.style.display = isStudent ? "" : "none";

                userFunction.value = isUser ? funcao : "";

                /* Desativar os campos do formulário que está escondido */
                userContainer.querySelectorAll("input, select, textarea, button")
                    .forEach(function (campo) {
                        campo.disabled = !isUser;
                    });

                studentContainer.querySelectorAll("input, select, textarea, button")
                    .forEach(function (campo) {
                        campo.disabled = !isStudent;
                    });
            }

            functionSelect.addEventListener("change", atualizarFormulario);

            /* Respeitar a função selecionada após um erro de validação */
            atualizarFormulario();

            /* FECHAR SIDEBAR AO CLICAR NO OVERLAY */
            if (overlay && sidebar) {
                overlay.addEventListener("click", function () {
                    sidebar.classList.remove("open");
                    overlay.classList.remove("active");
                });
            }

            /* REMOVER MENSAGEM DE SUCESSO */
            setTimeout(function () {
                const toast = document.getElementById("toast-success");

                if (toast) {
                    toast.remove();
                }
            }, 5500);
        });
    </script>

</body>
</html>






