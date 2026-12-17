<!-- =====================================================
     CSM SMARTSCHOOL
     MODAL DE AUTENTICAÇÃO
     PERSONNEL / ÉLÈVE
===================================================== -->

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    rel="stylesheet"
>


<div
    class="modal fade"
    id="loginModal"
    tabindex="-1"
    aria-labelledby="loginModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <!-- =====================================
                 LOGÓTIPO
            ====================================== -->

            <div class="text-center my-3">

                <img
                    src="{{ asset('img/logo2.png') }}"
                    alt="SmartSchool Logo"
                    style="max-height: 30px;"
                >

            </div>

            <h2 id="loginModalLabel" class="visually-hidden">
                Authentification CSM SmartSchool
            </h2>

            <br>


            <!-- =====================================
                 SEPARADORES DE AUTENTICAÇÃO
            ====================================== -->

            <ul
                class="nav nav-tabs nav-justified"
                id="authenticationTabs"
                role="tablist"
            >

                <!-- LOGIN PERSONNEL -->

                <li class="nav-item" role="presentation">

                    <button
                        class="nav-link active"
                        id="loginPersonnelTab"
                        data-bs-toggle="tab"
                        data-bs-target="#loginTab"
                        type="button"
                        role="tab"
                        aria-controls="loginTab"
                        aria-selected="true"
                    >

                        <i class="bi bi-person-badge"></i>

                        {{ __('messages.Login') }}

                    </button>

                </li>


                <!-- LOGIN ÉLÈVE -->

                <li class="nav-item" role="presentation">

                    <button
                        class="nav-link"
                        id="loginEleveTab"
                        data-bs-toggle="tab"
                        data-bs-target="#eleveTab"
                        type="button"
                        role="tab"
                        aria-controls="eleveTab"
                        aria-selected="false"
                    >

                        <i class="bi bi-mortarboard"></i>

                        {{ __('messages.Student Login') }}

                    </button>

                </li>

            </ul>


            <!-- =====================================
                 CONTEÚDO DO MODAL
            ====================================== -->

            <div class="modal-body">

                <!-- MENSAGENS -->

                @if(session('success'))

                    <div class="toast-success" role="status">

                        <i class="bi bi-check-circle"></i>

                        {{ session('success') }}

                    </div>

                @endif


                @if(session('login_error'))

                    <div class="toast-error" role="alert">

                        <i class="bi bi-exclamation-triangle"></i>

                        {{ session('login_error') }}

                    </div>

                @endif


                <div class="tab-content" id="authenticationTabsContent">


                    <!-- =====================================
                         LOGIN PERSONNEL
                    ====================================== -->

                    <div
                        class="tab-pane fade show active"
                        id="loginTab"
                        role="tabpanel"
                        aria-labelledby="loginPersonnelTab"
                        tabindex="0"
                    >

                        <form
                            method="POST"
                            action="{{ route('login') }}"
                        >

                            @csrf


                            <!-- ERROS -->

                            @if($errors->any() && old('auth_type', 'personnel') === 'personnel')

                                <div class="alert alert-danger">

                                    <ul class="mb-0">

                                        @foreach($errors->all() as $error)

                                            <li>{{ $error }}</li>

                                        @endforeach

                                    </ul>

                                </div>

                            @endif


                            <input
                                type="hidden"
                                name="auth_type"
                                value="personnel"
                            >


                            <!-- EMAIL -->

                            <input
                                type="email"
                                class="form-control mb-3"
                                name="email"
                                value="{{ old('auth_type', 'personnel') === 'personnel' ? old('email') : '' }}"
                                placeholder="Entrez votre email"
                                autocomplete="username"
                                required
                            >


                            <!-- PASSWORD -->

                            <div class="input-group mb-3">

                                <input
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    id="login_password"
                                    placeholder="Mot de passe"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('login_password', this)"
                                    aria-label="Afficher ou masquer le mot de passe"
                                >

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>


                            <!-- REMEMBER ME -->

                            <div class="form-check mb-3">

                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    name="remember"
                                    id="rememberPersonnel"
                                >

                                <label
                                    class="form-check-label"
                                    for="rememberPersonnel"
                                >

                                    Se souvenir de moi

                                </label>

                            </div>


                            <!-- BOTÃO LOGIN -->

                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                            >

                                Connecter

                            </button>

                        </form>


                        <!-- RECUPERAÇÃO DE PASSWORD -->

                        @if(Route::has('password.request'))

                            <div class="text-center mt-3">

                                <a href="{{ route('password.request') }}">

                                    Mot de passe oublié ?

                                </a>

                            </div>

                        @endif

                    </div>


                    <!-- =====================================
                         LOGIN DOS ALUNOS
                    ====================================== -->

                    <div
                        class="tab-pane fade"
                        id="eleveTab"
                        role="tabpanel"
                        aria-labelledby="loginEleveTab"
                        tabindex="0"
                    >

                        <!-- FORMULÁRIO DOS ALUNOS -->

                        <form
                            method="POST" action="{{ Route::has('aluno.login.submit') ? route('aluno.login.submit') : '#' }}"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="auth_type"
                                value="eleve"
                            >


                            <!-- ERROS -->

                            @if($errors->any() && old('auth_type') === 'eleve')

                                <div class="alert alert-danger">

                                    <ul class="mb-0">

                                        @foreach($errors->all() as $error)

                                            <li>{{ $error }}</li>

                                        @endforeach

                                    </ul>

                                </div>

                            @endif


                            <!-- EMAIL DO ALUNO -->

                            <div class="mb-3">

                                <input
                                    type="email"
                                    class="form-control"
                                    name="email"
                                    value="{{ old('auth_type') === 'eleve' ? old('email') : '' }}"
                                    placeholder="Entrez votre email"
                                    autocomplete="username"
                                    required
                                >

                            </div>


                            <!-- PASSWORD DO ALUNO -->

                            <div class="input-group mb-3">

                                <input
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    id="eleve_password"
                                    placeholder="Mot de passe"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('eleve_password', this)"
                                    aria-label="Afficher ou masquer le mot de passe"
                                >

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>


                            <!-- REMEMBER ME -->

                            <div class="form-check mb-3">

                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    name="remember"
                                    id="rememberEleve"
                                >

                                <label
                                    class="form-check-label"
                                    for="rememberEleve"
                                >

                                    Se souvenir de moi

                                </label>

                            </div>


                            <!-- BOTÃO LOGIN ALUNO -->

                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                            >

                                <i class="bi bi-box-arrow-in-right"></i>

                                Connecter

                            </button>

                        </form>

                    </div>

                </div>

            </div>


            <!-- =====================================
                 RODAPÉ DO MODAL
            ====================================== -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-primary"
                    data-bs-dismiss="modal"
                >

                    CLOSE

                </button>

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     ESTILOS
===================================================== -->

<style>

    /* SEPARADORES */

    #loginModal .nav-tabs .nav-link {
        color: #007bff;
        font-size: 17px;
        font-weight: 500;
        padding: 15px 10px;
        transition: all 0.3s ease;
    }

    #loginModal .nav-tabs .nav-link.active {
        color: #000;
        background-color: #fff;
        border-bottom: 2px solid #fff;
    }

    #loginModal .nav-tabs .nav-link:hover {
        color: #0355ad;
    }

    /* CAMPOS */

    #loginModal .form-control {
        padding: 12px 15px;
        border-radius: 7px;
    }

    #loginModal .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
    }

    /* BOTÕES */

    #loginModal .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        padding: 10px;
        font-size: 17px;
        border-radius: 7px;
        transition: 0.3s;
    }

    #loginModal .btn-primary:hover {
        background-color: #0355ad;
        border-color: #0355ad;
    }

    /* ÍCONE DO ALUNO */

    #loginModal .student-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #e8f2ff;
        color: #007bff;
        font-size: 32px;
    }

    /* TOAST SUCCESS */

    .toast-success {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #38a169;
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideIn .4s, fadeOut .5s 3.5s forwards;
    }

    /* TOAST ERROR */

    .toast-error {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #e53e3e;
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideIn .4s, fadeOut .5s 3.5s forwards;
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

    /* RESPONSIVIDADE */

    @media (max-width: 576px) {

        #loginModal .nav-tabs .nav-link {
            font-size: 13px;
            padding: 12px 5px;
        }

        #loginModal .modal-body {
            padding: 15px;
        }

        #loginModal .student-icon {
            width: 55px;
            height: 55px;
            font-size: 27px;
        }

    }

</style>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function() {

    const modalElement = document.getElementById('loginModal');

    if (!modalElement) {
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    const authType = @json(old('auth_type', 'personnel'));

    const hasErrors = @json($errors->any());

    const hasSuccess = @json((bool) session('success'));

    const hasLoginError = @json((bool) session('login_error'));

   
        if (
        hasErrors ||
        hasSuccess ||
        hasLoginError ||
        authType === 'eleve'    
        )  {

        modal.show();

        if (authType === 'eleve') {

            const eleveTab = document.getElementById('loginEleveTab');

            bootstrap.Tab.getOrCreateInstance(eleveTab).show();

        } else {

            const personnelTab = document.getElementById('loginPersonnelTab');

            bootstrap.Tab.getOrCreateInstance(personnelTab).show();

        }

    }

});


function togglePassword(fieldId, button) {

    const input = document.getElementById(fieldId);

    const icon = button.querySelector("i");

    if (!input || !icon) {
        return;
    }

    if (input.type === "password") {

        input.type = "text";

        icon.classList.remove("bi-eye");

        icon.classList.add("bi-eye-slash");

    } else {

        input.type = "password";

        icon.classList.remove("bi-eye-slash");

        icon.classList.add("bi-eye");

    }

}

</script>