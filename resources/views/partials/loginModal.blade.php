<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CSM SmartSchool | Connexion</title>

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="icon" href="{{ asset('img/books.jpg') }}">

    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">

    <style>

        /* ESTILOS GLOBAIS */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        /* NAVBAR */

        .navbar {
            background-color: #0355ad;
            padding: 15px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo img {
            width: 145px;
            height: auto;
        }

        .navbar .search {
            flex-grow: 1;
            max-width: 600px;
            margin-left: 20px;
        }

        .navbar input[type="text"] {
            width: 100%;
            padding: 7px;
            border: none;
            border-radius: 2px;
        }

        .navbar .icons {
            display: flex;
            gap: 15px;
        }

        .navbar .icon {
            cursor: pointer;
        }

        /* MENU LATERAL */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background-color: #f9f9f9;
            overflow-x: hidden;
            transition: 0.3s;
            padding-top: 20px;
            z-index: 1050;
        }

        .sidebar.open {
            width: 180px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 8px 15px;
            text-decoration: none;
            color: #333;
            font-size: 18px;
            margin: 0;
        }

        .sidebar a:hover {
            background-color: #afc393;
            color: black;
        }

        .submenu a {
            font-size: 15px;
            padding: 5px 15px;
        }

        .submenu {
            display: none;
            flex-direction: column;
            padding-left: 15px;
        }

        .has-submenu.open + .submenu {
            display: flex;
        }

        .sidebar .has-submenu {
            margin-bottom: 10px;
        }

        .sidebar hr {
            margin: 5px 0;
        }

        /* CONTEÚDO PRINCIPAL */

        .main-content {
            padding: 20px;
            margin-left: 0;
            transition: margin-left 0.3s ease;
        }

        .main-content.sidebar-open {
            margin-left: 180px;
        }

        .menu-toggle {
            cursor: pointer;
            font-size: 24px;
            padding: 10px;
        }

        /* OVERLAY */

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 1040;
        }

        .overlay.active {
            display: block;
        }

        /* CAROUSEL */

        .carousel-inner img {
            max-height: 500px;
            object-fit: cover;
        }

        /* FORMULÁRIO */

        .form-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .login-fieldset {
            border-radius: 10px;
            border: 2px solid #007bff;
            padding: 20px;
            min-width: 0;
        }

        .login-legend {
            float: none;
            width: auto;
            padding: 0 10px;
            margin: 0 auto 15px;
            color: #007bff;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }

        /* LINK DO LOGIN DOS ALUNOS */

        .student-login-link {
            color: #007bff;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s;
        }

        .student-login-link:hover {
            color: #0355ad;
            text-decoration: underline;
        }

        /* MENSAGEM DE SUCESSO */

        .toast-success {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #38a169;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            animation: slideIn 0.5s, fadeOut 0.5s 3.5s forwards;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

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

        /* RODAPÉ */

        .cpy-right {
            padding: 1em;
            background: #6887ff;
        }

        .cpy-right p {
            color: #fff;
        }

        .cpy-right p a {
            color: #fff;
        }

        /* IDIOMAS */

        .language-switcher a {
            margin: 0 5px;
            text-decoration: none;
            font-size: 20px;
        }

        /* CONTACTOS */

        .contact-section {
            background: #f8f9fa;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 2rem auto;
            padding: 2rem;
        }

        .contact-header {
            position: relative;
            margin-bottom: 2.5rem;
        }

        .contact-header h4 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2c3e50;
            position: relative;
            display: inline-block;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .contact-info-item {
            transition: all 0.3s ease;
            padding: 1.2rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .contact-info-item:hover {
            background: rgba(79, 172, 254, 0.05);
            transform: translateX(10px);
        }

        .contact-info-item i {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            color: white;
            font-size: 1.4rem;
        }

        .contact-form label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 0.5rem;
            display: block;
        }

        .contact-form .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem 1.25rem;
            transition: all 0.3s ease;
        }

        .contact-form .form-control:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.25);
        }

        .submit-btn {
            font-weight: 600;
            letter-spacing: 0.5px;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
        }

        /* RESPONSIVIDADE */

        @media (max-width: 768px) {

            .contact-section {
                padding: 1.5rem;
                margin: 1rem;
            }

            .contact-info-item {
                margin-bottom: 1rem;
            }

            .contact-form .row {
                gap: 1rem;
            }

            .main-content.sidebar-open {
                margin-left: 0;
            }

            .form-container {
                padding: 15px;
            }

            .login-fieldset {
                padding: 15px;
            }

            .navbar .search {
                max-width: 180px;
            }

        }

        @media (max-width: 480px) {

            .navbar .logo img {
                width: 110px;
            }

            .navbar .search {
                display: none;
            }

            .main-content {
                padding: 12px;
            }

            .login-legend {
                font-size: 18px;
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

            <img
                src="{{ asset('img/logo.png') }}"
                alt="SmartSchool Logo"
            >

        </div>

        <div class="search">

            <input
                type="text"
                placeholder="Pesquisar..."
            >

        </div>

    </div>


    <!-- SIDEBAR -->

    @include('partials.sidebarlogin')


    <!-- CONTEÚDO PRINCIPAL -->

    <div class="main-content" id="main-content">

        <div
            class="container d-flex flex-column justify-content-center align-items-center"
            style="min-height: 100vh;"
        >

            <!-- IMAGEM -->

            <div class="text-center mb-4">

                <img
                    src="{{ asset('img/enter.png') }}"
                    alt="Imagem do Formulário"
                    style="height: 80px;"
                >

            </div>


            <!-- FORMULÁRIO -->

            <div class="form-container">

                <!-- ERRO DE SESSÃO -->

                @if(session('error'))

                    <div class="alert alert-danger mb-3">

                        {{ session('error') }}

                    </div>

                @endif


                <!-- SUCESSO -->

                @if(session('success'))

                    <div
                        id="toast-success"
                        class="toast-success"
                        role="status"
                    >

                        {{ session('success') }}

                    </div>

                @endif


                <fieldset class="login-fieldset">

                    <!-- TÍTULO -->

                    <legend class="login-legend">

                        CONNEXION

                    </legend>


                    <!-- LOGIN DOS ALUNOS -->

                    <p
                        class="text-center"
                        style="color: #6c757d;"
                    >

                        <a
                            href="{{ route('aluno.login') }}"
                            class="student-login-link"
                        >

                            <i class="fas fa-user-graduate"></i>

                            Connexion Élève ?

                        </a>

                    </p>


                    <!-- ERROS DE VALIDAÇÃO -->

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <!-- LOGIN PRINCIPAL -->

                    <form
                        method="POST"
                        action="{{ route('login') }}"
                    >

                        @csrf


                        <div class="row">

                            <!-- EMAIL -->

                            <div class="col-md-12 mb-3">

                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Entrez votre email"
                                >

                                @error('email')

                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            <!-- PASSWORD -->

                            <div class="col-md-12 mb-3">

                                <input
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Entrez votre mot de passe"
                                >

                                @error('password')

                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            <!-- REMEMBER ME -->

                            <div class="col-md-12 mb-3">

                                <div class="form-check">

                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        id="remember_me"
                                        name="remember"
                                    >

                                    <label
                                        class="form-check-label"
                                        for="remember_me"
                                    >

                                        Se souvenir de moi

                                    </label>

                                </div>

                            </div>


                            <!-- BOTÃO LOGIN -->

                            <div class="col-md-12 mt-3">

                                <button
                                    type="submit"
                                    class="btn btn-primary w-100 py-2"
                                >

                                    Connecter

                                </button>

                            </div>


                            <!-- RECUPERAÇÃO DE PASSWORD -->

                            @if (Route::has('password.request'))

                                <div class="col-md-12 mt-2 text-center">

                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-decoration-none text-primary"
                                    >

                                        Mot de passe oublié ?

                                    </a>

                                </div>

                            @endif

                        </div>

                    </form>

                </fieldset>

            </div>

        </div>

    </div>


    <!-- JAVASCRIPT -->

    <script>

        function toggleMenu() {

            const sidebar = document.getElementById("sidebar");

            const overlay = document.getElementById("overlay");

            const mainContent = document.getElementById("main-content");

            if (sidebar && overlay && mainContent) {

                sidebar.classList.toggle("open");

                overlay.classList.toggle("active");

                mainContent.classList.toggle("sidebar-open");

            }

        }


        function toggleSubmenu(element) {

            element.classList.toggle("open");

        }


        function toggleCardDescription(cardId) {

            const cardDescription = document.getElementById('desc-' + cardId);

            const button = document.getElementById('btn-' + cardId);

            if (!cardDescription || !button) {
                return;
            }

            if (cardDescription.style.display === 'none') {

                cardDescription.style.display = 'block';

                button.innerText = 'Ver menos';

            } else {

                cardDescription.style.display = 'none';

                button.innerText = 'Ver mais';

            }

        }

    </script>


    <!-- BOOTSTRAP JS -->

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
    ></script>


    <br>
    <hr>
    <br>


    <!-- COPYRIGHT -->

    <div class="cpy-right text-center">

        <p>

            © {{ date('Y') }} complexe scolaire multinacional.
            All rights reserved

        </p>

    </div>

</body>

</html>s