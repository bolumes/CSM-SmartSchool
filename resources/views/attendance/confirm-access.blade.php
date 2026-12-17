<!DOCTYPE html>
<html lang="pt-PT">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Confirmar Acesso</title>

    <!-- CSS PRINCIPAL -->
    <link 
        rel="stylesheet"
        href="{{ asset('css/style1.css') }}"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    >

    <!-- Favicon -->
    <link
        rel="icon"
        href="{{ asset('img/books.png') }}"
    >

    <style>

        /* =====================================================
           CONTAINER
        ===================================================== */

        .notas-wrapper {
            width: 100%;
        }


        /* =====================================================
           INFORMAÇÃO DE SEGURANÇA
        ===================================================== */

        .students-info {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #334155;
            font-size: 14px;
        }

        .students-info i {
            color: #2563eb;
            margin-right: 6px;
        }


        /* =====================================================
           FORMULÁRIO
        ===================================================== */

        .filters-grid {
            display: grid;
            grid-template-columns: 1fr;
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
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        }


        /* =====================================================
           MENSAGENS DE ERRO
        ===================================================== */

        .error-message {
            color: #c53030;
            margin-bottom: 15px;
            background: #fff5f5;
            border: 1px solid #feb2b2;
            padding: 12px;
            border-radius: 6px;
        }

        .error-message i {
            margin-right: 5px;
        }

        .error-message ul {
            margin-top: 8px;
            margin-bottom: 0;
        }


        /* =====================================================
           AÇÕES
        ===================================================== */

            .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 12px 20px;
            background: #64748b;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: .2s;
        }

        .btn-back:hover {
            background: #475569;
            color: #fff;
        }

        .btn-save {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            width: auto;
        }

        .btn-save:hover {
            background: #1d4ed8;
        }


        /* =====================================================
           RESPONSIVO
        ===================================================== */

        @media (max-width: 768px) {

            .actions {
                flex-direction: column;
            }

            .btn-back,
            .btn-save {
                width: 100%;
                justify-content: center;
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

                CONFIRMAR ACESSO A ASSIDUIDADE

            </h4>

        </legend>


        <div class="container notas-wrapper">


            <!-- =================================================
                 IMAGEM
            ================================================= -->

            <div class="form-image">

                <img
                    src="{{ asset('img/security.png') }}"
                    alt="Segurança"
                    style="
                        height: 60px;
                        margin-left: 40px;
                    "
                >

            </div>


            <!-- =================================================
                 FORMULÁRIO
            ================================================= -->

            <div class="form-container">


                <!-- =================================================
                     ERRO DA SESSÃO
                ================================================= -->

                @if(session('error'))

                    <div class="error-message">

                        <i class="fas fa-exclamation-triangle"></i>

                        {{ session('error') }}

                    </div>

                @endif


                <!-- =================================================
                     ERROS DE VALIDAÇÃO
                ================================================= -->

                @if($errors->any())

                    <div class="error-message">

                        <strong>

                            <i class="fas fa-exclamation-triangle"></i>

                            Existem erros:

                        </strong>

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
                     INFORMAÇÃO DE SEGURANÇA
                ================================================= -->

                <div class="students-info">

                    <img
                        src="{{ asset('img/chat11.jpg') }}"
                        alt="Segurança"
                        style="width:22px; height:22px; vertical-align:middle; margin-right:6px;"
                    >

                    <strong>Verificação de Segurança</strong>

                    <br><br>

                    Por motivos de segurança e integridade académica, é necessário confirmar a sua
                    identidade antes de aceder às informações de assiduidade dos alunos.

                </div>


                <!-- =================================================
                     FORM
                ================================================= -->

                <form action="{{ route('attendance.verify.access') }}" method="POST" id="confirmAccessForm">
                    
                    @csrf

                    <div class="form-group">

                        <label for="email"> Email </label>

                        <div style="position:relative;">

                            <i class="fas fa-envelope" style="position:absolute; left:12px; top:13px; color:#64748b;"></i>
                            <input type="text" name="email" id="email" value="{{ auth()->user()->email }}" readonly
                                class="form-control"
                                style="padding-left:40px;"
                                required>

                        </div>


                        <label for="password"> Palavra-passe </label>

                        <div style="position:relative;">

                            <i class="fas fa-lock" style="position:absolute;left:12px;top:13px;color:#64748b;"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Introduza a sua palavra-passe"
                                autocomplete="current-password"
                                style="padding-left:40px;"
                                required
                            >

                        </div>

                    </div>

                    <div class="actions">

                        <a href="javascript:history.back();" class="btn-back">
                            <i class="fas fa-arrow-left"></i>
                            Voltar
                        </a>

                        <button
                            type="submit"
                            id="confirmButton"
                            class="btn-save"
                        >
                            <i class="fas fa-shield-alt"></i>
                            Confirmar Identidade
                        </button>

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

function toggleMenu()
{
    const sidebar =
        document.getElementById('sidebar');

    const overlay =
        document.getElementById('overlay');


    if (sidebar)
    {
        sidebar.classList.toggle('open');
    }


    if (overlay)
    {
        overlay.classList.toggle('active');
    }
}


/* =========================================================
   SUBMENU
========================================================= */

function toggleSubmenu(element)
{
    element.classList.toggle('open');

    const submenu =
        element.nextElementSibling;


    if (!submenu)
    {
        return;
    }


    submenu.style.display =
        submenu.style.display === 'flex'
            ? 'none'
            : 'flex';
}


/* =========================================================
   EVITAR DUPLO CLIQUE
========================================================= */

const confirmAccessForm =
    document.getElementById('confirmAccessForm');

const confirmButton =
    document.getElementById('confirmButton');


if (confirmAccessForm)
{
    confirmAccessForm.addEventListener(
        'submit',
        function()
        {

            if (confirmButton)
            {
                confirmButton.disabled = true;

                confirmButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin"></i> A confirmar...';
            }

        }
    );
}


</script>


</body>

</html>

