@php

    /*
    |--------------------------------------------------------------------------
    | IDENTIFICAÇÃO DO UTILIZADOR
    |--------------------------------------------------------------------------
    */

    // Utilizador autenticado pelo Laravel
    $user = auth()->user();

    // Aluno autenticado através da sessão
    $eleve = null;

    if (
        !$user &&
        session('eleve_authenticated') === true &&
        session()->has('eleve_id')
    ) {
        $eleve = \App\Models\Eleve::find(
            session('eleve_id')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTENTICAÇÃO
    |--------------------------------------------------------------------------
    */

    $isEleve = $eleve !== null;

    $isAuthenticated = $user !== null || $isEleve;

    /*
    |--------------------------------------------------------------------------
    | PERFIL ATUAL
    |--------------------------------------------------------------------------
    */

    $perfilAtual = $isEleve
        ? 'Eleve'
        : ($user?->function);

    /*
    |--------------------------------------------------------------------------
    | FUNÇÕES ADMINISTRATIVAS
    |--------------------------------------------------------------------------
    */

    $isAdmin = $perfilAtual === 'Admin';

    $isDirection = $perfilAtual === 'Direction';

    $isSeDirection = $perfilAtual === 'Se_Direction';

    $isSeAdministratif = $perfilAtual === 'Se_Administratif';

    $isSeFinancier = $perfilAtual === 'Se_Financier';

    /*
    |--------------------------------------------------------------------------
    | ADMIN / DIRECTION
    |--------------------------------------------------------------------------
    */

    $isAdminOrDirection = in_array(
        $perfilAtual,
        [
            'Admin',
            'Direction',
        ],
        true
    );

    /*
    |--------------------------------------------------------------------------
    | GESTÃO DE ANÚNCIOS
    |--------------------------------------------------------------------------
    */

    $canManageAnnouncements = in_array(
        $perfilAtual,
        [
            'Admin',
            'Direction',
            'Se_Direction',
        ],
        true
    );

    /*
    |--------------------------------------------------------------------------
    | GESTÃO DA DIREÇÃO
    |--------------------------------------------------------------------------
    */

    $canManageDirection = in_array(
        $perfilAtual,
        [
            'Admin',
            'Direction',
            'Se_Direction',
        ],
        true
    );

    /*
    |--------------------------------------------------------------------------
    | PROFESSOR
    |--------------------------------------------------------------------------
    */

    $isProfessor = $perfilAtual === 'Professeur';

    /*
    |--------------------------------------------------------------------------
    | ENCARREGADO DE EDUCAÇÃO
    |--------------------------------------------------------------------------
    */

    $isParent = $perfilAtual === 'Parent';

    /*
    |--------------------------------------------------------------------------
    | CHAT PROFESSOR
    |--------------------------------------------------------------------------
    */

    $canChatProfessor = $user !== null
        && $user->chat_professor == 1;

@endphp


<!-- =========================================================
     OVERLAY
========================================================= -->

<div
    class="overlay"
    id="overlay"
    onclick="toggleMenu()"
></div>


<!-- =========================================================
     SIDEBAR
========================================================= -->

<div
    class="sidebar"
    id="sidebar"
>


    <!-- =====================================================
         ACCUEIL
    ====================================================== -->

    <a href="{{ route('home.welcome') }}">

        <span class="icon">🏠</span>

        {{ __('messages.Home') }}

    </a>

    <hr>


    <!-- =====================================================
         COMUNICADOS / NEWS
         
         Admin
         Direction
         Se_Direction
    ====================================================== -->

    @if($isAuthenticated)

        <a
            class="has-submenu"
            onclick="toggleSubmenu(this)"
        >

            <span class="icon">📢</span>

            {{ __('messages.News') }}

        </a>


        <div class="submenu">


            <!-- Pesquisar comunicados -->

            <a href="{{ route('anuncios.search') }}">

                <i class="fas fa-search"></i>

                {{ __('messages.Search') }}

            </a>


            <!-- Criar comunicado
                 Admin / Direction / Se_Direction -->

            @if($canManageAnnouncements)

                <a href="{{ route('anuncios.create') }}">

                    <i class="fas fa-plus"></i>

                    {{ __('messages.Create') }}

                </a>

            @endif


            <!-- Lista de comunicados -->

            <a href="{{ route('anuncios.listanuncios') }}">

                <i class="fas fa-list"></i>

                {{ __('messages.List') }}

            </a>

        </div>

        <hr>

    @endif


    <!-- =====================================================
         GESTÃO ACADÉMICA
    ====================================================== -->

    @if($isAuthenticated)

        <a href="{{ route('home.gestacad') }}">

            <span class="icon">📚</span>

            {{ __('messages.Manage') }}

        </a>

        <hr>

    @endif


    <!-- =====================================================
         GESTÃO DE EVENTOS
    ====================================================== -->

    @if($isAuthenticated)

        <a href="{{ route('home.gesteventos') }}">

            <span class="icon">📅</span>

            {{ __('messages.ManageEvents') }}

        </a>

        <hr>

    @endif


    <!-- =====================================================
         GESTÃO CHAT
    ====================================================== -->

    @if($user)

        <a href="{{ route('home.gestchat') }}">

            <span class="icon">💬</span>

            {{ __('messages.ManageChat') }}

        </a>

        <hr>

    @endif


   <!-- =====================================================
     CONFIGURAÇÕES / SETTINGS
     TODOS OS UTILIZADORES AUTENTICADOS
===================================================== -->

@if($isAuthenticated)

    <a
        class="has-submenu"
        onclick="toggleSubmenu(this)"
    >

        <span class="icon">⚙️</span>

        {{ __('messages.Settings') }}

    </a>

    <div class="submenu">

        <!-- ==========================================
             UTILIZADORES NORMAIS
        =========================================== -->

        @if($user !== null)

            <!-- MEUS DADOS -->

            <a href="{{ route('users.show', $user->id) }}">

                <i class="fas fa-user"></i>

                Meus dados

            </a>


            <!-- EDITAR MEUS DADOS -->

            <a href="{{ route('users.edit', $user->id) }}">

                <i class="fas fa-user-edit"></i>

                Editar meus dados

            </a>


            <!-- CONFIGURAÇÕES DA CONTA -->

            <a href="{{ route('home.settings') }}">

                <i class="fas fa-cog"></i>

                {{ __('messages.Settings') }}

            </a>

        @endif


        <!-- ==========================================
             ALUNOS
        =========================================== -->

        @if($isEleve)

            <!-- MEUS DADOS -->

            <a href="{{ route('aluno.perfil') }}">

                <i class="fas fa-user-graduate"></i>

                Meus dados

            </a>


            <!-- EDITAR MEUS DADOS -->

            <a href="{{ route('aluno.perfil.edit') }}">

                <i class="fas fa-user-edit"></i>

                Editar meus dados

            </a>

        @endif

    </div>

    <hr>

@endif

    <!-- =====================================================
         ACESSO RÁPIDO
         
         Admin
         Direction
         Se_Direction
    ====================================================== -->

    @if($canManageDirection)

        <a href="{{ route('home.acessrapide') }}">

            <span class="icon">🎯</span>

            {{ __('messages.quickAccess') }}

        </a>

        <hr>

    @endif


    <!-- =====================================================
         LOGOUT
         
         TODOS OS UTILIZADORES AUTENTICADOS
    ====================================================== -->

    @if($isAuthenticated)

        <a
            href="#"
            data-bs-toggle="modal"
            data-bs-target="#logoutModal"
            class="has-submenu"
        >

            <span class="icon">

                <i class="fas fa-power-off"></i>

            </span>

            {{ __('messages.Logout') }}

        </a>

        <hr>

    @endif


</div>


<!-- =========================================================
     JAVASCRIPT DO SIDEBAR
========================================================= -->

<script>


/*
|--------------------------------------------------------------------------
| ABRIR / FECHAR SIDEBAR
|--------------------------------------------------------------------------
*/

function toggleMenu() {

    const sidebar =
        document.getElementById("sidebar");

    const overlay =
        document.getElementById("overlay");


    if (!sidebar || !overlay) {

        console.error(
            "Sidebar ou overlay não encontrados no DOM"
        );

        return;
    }


    sidebar.classList.toggle("open");

    overlay.classList.toggle("active");

}


/*
|--------------------------------------------------------------------------
| SUBMENU
|--------------------------------------------------------------------------
*/

function toggleSubmenu(element) {

    if (!element) {
        return;
    }


    element.classList.toggle("open");


    const submenu =
        element.nextElementSibling;


    if (!submenu) {
        return;
    }


    if (submenu.style.display === "flex") {

        submenu.style.display = "none";

    } else {

        submenu.style.display = "flex";

    }

}


/*
|--------------------------------------------------------------------------
| FECHAR AO CLICAR NO OVERLAY
|--------------------------------------------------------------------------
*/

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const overlay =
            document.getElementById("overlay");

        const sidebar =
            document.getElementById("sidebar");


        if (overlay && sidebar) {

            overlay.addEventListener(
                "click",
                function () {

                    sidebar.classList.remove("open");

                    overlay.classList.remove("active");

                }
            );

        }

    }
);

</script>