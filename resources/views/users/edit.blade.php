<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM-SmartSchool</title>

    <link rel="stylesheet" href="{{ asset('css/styledroit.css') }}">

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        rel="stylesheet"
    >

    <link rel="icon" href="{{ asset('img/books.png') }}">

    <style>
        /* =========================================================
           FORMULÁRIO
        ========================================================= */

        .permission-table input,
        .permission-table select,
        .permission-table textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .permission-table textarea {
            resize: vertical;
        }

        .permission-table label {
            font-weight: normal;
            display: block;
            margin: 0;
        }

        /* Campo readonly */
        .readonly-field {
            background-color: #f1f1f1 !important;
            cursor: not-allowed;
        }

        /* =========================================================
           BOTÕES
        ========================================================= */

        .btn-group-center {
            text-align: center;
            margin-top: 10px;
        }

        .action-btn {
            padding: 8px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
        }

        .btn-submit {
            background-color: #1c359d;
            color: white;
        }

        .btn-submit:hover {
            background-color: #142a7a;
        }

        /* =========================================================
           MENSAGENS DE ERRO
        ========================================================= */

        .error-messages {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }

        .error-messages ul {
            margin: 0;
            padding-left: 20px;
        }

        /* =========================================================
           TOAST
        ========================================================= */

        .toast {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }



        /* ==========================================
   RÉINITIALISATION DU MOT DE PASSE
========================================== */

.password-reset-box {
    background: #f4f7ff;
    border: 1px solid #dbe4ff;
    border-left: 4px solid #1c359d;
    border-radius: 8px;
    padding: 15px;
    transition: all 0.3s ease;
}

.password-reset-box:hover {
    background: #edf2ff;
    border-color: #b8c8ff;
}

/* Checkbox e texto */

.password-reset-label {
    display: flex !important;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500 !important;
    color: #243b70;
    line-height: 1.5;
}

/* Checkbox personalizado */

.permission-table .password-reset-checkbox {
    width: 18px;
    height: 18px;
    min-width: 18px;
    margin: 0;
    cursor: pointer;
    accent-color: #1c359d;
}

/* Ícone */

.password-reset-icon {
    color: #1c359d;
    font-size: 18px;
}

/* Mensagem de aviso */

.password-reset-warning {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-top: 12px;
    padding: 10px 12px;
    background: #fff4e5;
    border: 1px solid #ffe0b2;
    border-radius: 6px;
    color: #9a5700;
    font-size: 12px;
    line-height: 1.5;
}

.password-reset-warning i {
    color: #e69500;
    font-size: 15px;
    margin-top: 2px;
}

/* Quando o checkbox está selecionado */

.password-reset-box:has(
    .password-reset-checkbox:checked
) {
    background: #eaf8ee;
    border-color: #a8dfb5;
    border-left-color: #198754;
}

.password-reset-box:has(
    .password-reset-checkbox:checked
) .password-reset-icon {
    color: #198754;
}

/* Responsividade */

@media (max-width: 600px) {

    .password-reset-box {
        padding: 12px;
    }

    .password-reset-label {
        font-size: 13px;
        gap: 8px;
    }

    .password-reset-warning {
        font-size: 11px;
    }
}
    </style>
</head>

<body>

    <!-- =========================================================
         NAVBAR
    ========================================================= -->

    <div class="navbar">

        <div class="menu-toggle" onclick="toggleMenu()">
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

    @include('partials.sidebarsettings')


    <!-- =========================================================
         CONTEÚDO PRINCIPAL
    ========================================================= -->

    <div class="main-content">

        <fieldset style="border-top: 1px solid blue; border-bottom: 1px solid blue; border-left: none; border-right: none;">

            <legend style="text-align: center;">
                <h4 style="color: blue;">
                    EDITER USER
                </h4>
            </legend>


            <div class="container">


                <!-- =================================================
                     IMAGEM
                ================================================== -->

                <div style="text-align: center;">

                    <img
                        src="{{ asset('img/modif01.png') }}"
                        alt="Edit Image"
                        style="height: 50px;"
                    >

                </div>


                <!-- =================================================
                     MENSAGEM DE SUCESSO
                ================================================== -->

                @if(session('success'))

                    <div class="toast">
                        {{ session('success') }}
                    </div>

                @endif


                <!-- =================================================
                     ERROS DE VALIDAÇÃO
                ================================================== -->

                @if($errors->any())

                    <div class="error-messages">

                        <ul>

                            @foreach($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <!-- =================================================
                     FORMULÁRIO
                ================================================== -->

                <form
                    action="{{ route('users.update', ['user' => $user->id]) }}"
                    method="POST"
                >

                    @csrf

                    @method('PUT')


                    <table class="permission-table">

                        <thead>

                            <tr>

                                <th>
                                    ATTRIBUT
                                </th>

                                <th>
                                    VALEUR
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <!-- =====================================
                                 NOME
                            ====================================== -->

                            <tr>

                                <td>
                                    <strong>
                                        Nom
                                    </strong>
                                </td>

                                <td>

                                    <input
                                        type="text"
                                        name="firstname"
                                        value="{{ old('firstname', $user->firstname) }}"
                                        required
                                    >

                                </td>

                            </tr>


                            <!-- =====================================
                                 PRÉNOM
                            ====================================== -->

                            <tr>

                                <td>
                                    <strong>
                                        Prénom
                                    </strong>
                                </td>

                                <td>

                                    <input
                                        type="text"
                                        name="lastname"
                                        value="{{ old('lastname', $user->lastname) }}"
                                        required
                                    >

                                </td>

                            </tr>


                            <!-- =====================================
                                 TELEFONE
                            ====================================== -->

                            <tr>

                                <td>
                                    <strong>
                                        Téléphone
                                    </strong>
                                </td>

                                <td>

                                    <input
                                        type="text"
                                        name="telephone"
                                        value="{{ old('telephone', $user->telephone) }}"
                                    >

                                </td>

                            </tr>


                            <!-- =====================================
                                 EMAIL
                            ====================================== -->

                            <tr>

                                <td>
                                    <strong>
                                        Email
                                    </strong>
                                </td>

                                <td>

                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email', $user->email) }}"
                                        required
                                    >

                                </td>

                            </tr>


                            <!-- =====================================
                                 ENDEREÇO
                            ====================================== -->

                            <tr>

                                <td>
                                    <strong>
                                        Adresse
                                    </strong>
                                </td>

                                <td>

                                    <input
                                        type="text"
                                        name="address"
                                        value="{{ old('address', $user->address) }}"
                                    >

                                </td>

                            </tr>


                            <!-- =====================================
                                 FUNÇÃO
                            ====================================== -->

                            @php

                                $currentUser = auth()->user();

                                /*
                                 * Estes perfis podem visualizar
                                 * a função, mas não podem alterá-la.
                                 */
                                $readOnlyFunctions = [
                                    'Professeur',
                                    'Parent',
                                    'Eleve',
                                ];

                            @endphp


                            <tr>

                                <td>

                                    <strong>
                                        Fonction
                                    </strong>

                                </td>


                                <td>


                                    @if(
                                        $currentUser &&
                                        in_array(
                                            $currentUser->function,
                                            $readOnlyFunctions
                                        )
                                    )

                                        {{-- =================================
                                             PROFESSOR / PARENT / ALUNO
                                             APENAS LEITURA
                                        ================================== --}}

                                        <input
                                            type="text"
                                            name="function"
                                            value="{{ old('function', $user->function) }}"
                                            readonly
                                            class="readonly-field"
                                        >

                                    @else

                                        {{-- =================================
                                             ADMIN / DIREÇÃO /
                                             SE_Direction /
                                             SE_FINANCIER /
                                             SE_ADMINISTRATIF

                                             PODEM ALTERAR
                                        ================================== --}}

                                        <select
                                            name="function"
                                            required
                                        >

                                            <option value="">
                                                Choisir...
                                            </option>


                                            <option
                                                value="Admin"
                                                {{ old('function', $user->function) === 'Admin' ? 'selected' : '' }}
                                            >
                                                Admin
                                            </option>


                                            <option
                                                value="Direction"
                                                {{ old('function', $user->function) === 'Direction' ? 'selected' : '' }}
                                            >
                                                Direction
                                            </option>


                                            <option
                                                value="Se_Direction"
                                                {{ old('function', $user->function) === 'Se_Direction' ? 'selected' : '' }}
                                            >
                                                Se_Direction
                                            </option>


                                            <option
                                                value="Se_Financier"
                                                {{ old('function', $user->function) === 'Se_Financier' ? 'selected' : '' }}
                                            >
                                                Se_Financier
                                            </option>


                                            <option
                                                value="Se_Administratif"
                                                {{ old('function', $user->function) === 'Se_Administratif' ? 'selected' : '' }}
                                            >
                                                Se_Administratif
                                            </option>


                                            <option
                                                value="Professeur"
                                                {{ old('function', $user->function) === 'Professeur' ? 'selected' : '' }}
                                            >
                                                Professeur
                                            </option>


                                            <option
                                                value="Parent"
                                                {{ old('function', $user->function) === 'Parent' ? 'selected' : '' }}
                                            >
                                                Parent
                                            </option>


                                            <option
                                                value="Eleve"
                                                {{ old('function', $user->function) === 'Eleve' ? 'selected' : '' }}
                                            >
                                                Eleve
                                            </option>

                                        </select>

                                    @endif


                                </td>

                            </tr>


                           <!-- =====================================
     PASSWORD
====================================== -->

<tr>
    <td>
        <strong>
            Mot de Passe
        </strong>
    </td>

    <td>
        <input
            type="password"
            name="password"
            placeholder="Laisser vide pour ne pas changer"
            autocomplete="new-password"
        >

        <small style="color: #6c757d;">
            Laisser vide pour conserver le mot de passe actuel.
        </small>
    </td>
</tr>


<!-- =====================================
     RÉINITIALISATION DU MOT DE PASSE
====================================== -->

@php
    $canResetPassword = auth()->check()
        && auth()->user()->function === 'Admin';
@endphp

@if($canResetPassword)

<tr>

    <td>
        <strong>
            Mot de passe
        </strong>
    </td>

    <td>

        <div class="password-reset-box">

            <!-- OPTION DE RÉINITIALISATION -->

            <label class="password-reset-label">

                <input
                    type="checkbox"
                    name="reset_password"
                    value="1"
                    class="password-reset-checkbox"
                    {{ old('reset_password') ? 'checked' : '' }}
                >

                <i class="fas fa-key password-reset-icon"></i>

                <span>
                    Réinitialiser le mot de passe
                    de cet utilisateur
                </span>

            </label>


            <!-- MESSAGE D'AVERTISSEMENT -->

            <div class="password-reset-warning">

                <i class="fas fa-exclamation-triangle"></i>

                <span>
                    <strong>Attention :</strong>

                    Cette action remplacera le mot de passe
                    actuel par un mot de passe temporaire.

                </span>

            </div>

        </div>

    </td>

</tr>

@endif

                            <!-- =====================================
                                 BOTÕES
                            ====================================== -->

                            <tr>

                                <td colspan="2">

                                    <div class="btn-group-center">


                                        <!-- VOLTAR -->

                                        <button
                                            type="button"
                                            class="action-btn btn-cancel"
                                            onclick="window.history.back()"
                                        >
                                            Annuler
                                        </button>


                                        <!-- ATUALIZAR -->

                                        <button
                                            type="submit"
                                            class="action-btn btn-submit"
                                        >
                                            Actualiser
                                        </button>


                                    </div>

                                </td>

                            </tr>


                        </tbody>

                    </table>

                </form>

            </div>

        </fieldset>

    </div>


    <!-- =========================================================
         JAVASCRIPT
    ========================================================= -->

    <script>

        /* =========================================================
           SIDEBAR TOGGLE
        ========================================================= */

        function toggleMenu() {

            const sidebar = document.getElementById("sidebar");

            if (sidebar) {

                sidebar.classList.toggle("open");

            }

        }


        /* =========================================================
           CLICK FORA DA SIDEBAR = FECHAR
        ========================================================= */

        document.addEventListener("click", function(event) {

            const sidebar = document.getElementById("sidebar");

            const toggleBtn = document.querySelector(".menu-toggle");


            if (!sidebar || !toggleBtn) {
                return;
            }


            if (
                !sidebar.contains(event.target) &&
                !toggleBtn.contains(event.target)
            ) {

                sidebar.classList.remove("open");

            }

        });


        /* =========================================================
           SUBMENU
        ========================================================= */

        function toggleSubmenu(element, event) {

            if (event) {
                event.preventDefault();
            }

            const submenu = element.nextElementSibling;


            if (submenu) {

                submenu.style.display =
                    submenu.style.display === "flex"
                        ? "none"
                        : "flex";

            }

        }

    </script>

</body>
</html>

