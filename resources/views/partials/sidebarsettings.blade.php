@php
    $user = auth()->user();


    /*
    |--------------------------------------------------------------------------
    | RELATÓRIOS
    |--------------------------------------------------------------------------
    |
    | Admin
    | Direction
    | Se_Direction
    | Se_Administratif
    | Se_Pedagogique
    |
    */

    $canViewReports = in_array($user->function, [
        'Admin',
        'Direction',
        'Se_Direction',
        'Se_Administratif',
        'Se_Pedagogique'
    ]);

    /*
    |--------------------------------------------------------------------------
    | VERIFICAÇÃO DO UTILIZADOR AUTENTICADO
    |--------------------------------------------------------------------------
    */

    $isAuthenticated = $user !== null;


    /*
    |--------------------------------------------------------------------------
    | FUNÇÕES
    |--------------------------------------------------------------------------
    */

    $isAdmin = $isAuthenticated && $user->function === 'Admin';

    $isDirection = $isAuthenticated && $user->function === 'Direction';

    $isSeDirection = $isAuthenticated && $user->function === 'Se_Direction';

    $isSeAdministratif = $isAuthenticated && $user->function === 'Se_Administratif';

    $isSeFinancier = $isAuthenticated && $user->function === 'Se_Financier';

    $isProfessor = $isAuthenticated && $user->function === 'Professeur';

    $isParent = $isAuthenticated && $user->function === 'Parent';

    $isEleve = $isAuthenticated && $user->function === 'Eleve';


    /*
    |--------------------------------------------------------------------------
    | GESTÃO DE UTILIZADORES
    |--------------------------------------------------------------------------
    |
    | Admin:
    |   Gestão total.
    |
    | Direction:
    |   Pode gerir utilizadores.
    |
    | Se_Administratif:
    |   Pode gerir apenas utilizadores inferiores
    |   ao seu próprio perfil.
    |
    */

    $canManageUsers = in_array($user->function, [
        'Admin',
        'Direction',
        'Se_Administratif'
    ]);


    /*
    |--------------------------------------------------------------------------
    | PERMISSÕES
    |--------------------------------------------------------------------------
    |
    | Apenas Admin.
    |
    */

    $canManagePermissions = $isAdmin;


    /*
    |--------------------------------------------------------------------------
    | ESTATÍSTICAS
    |--------------------------------------------------------------------------
    |
    | Admin + Direction.
    |
    */

    $canViewStatistics = in_array($user->function, [
        'Admin',
        'Direction'
    ]);


    /*
    |--------------------------------------------------------------------------
    | LOGS
    |--------------------------------------------------------------------------
    |
    | Admin + Direction.
    |
    */

    $canViewLogs = in_array($user->function, [
        'Admin',
        'Direction'
    ]);


    /*
    |--------------------------------------------------------------------------
    | DADOS PRÓPRIOS
    |--------------------------------------------------------------------------
    |
    | TODOS os utilizadores autenticados podem:
    |
    | - Listar/consultar os seus dados
    | - Visualizar o seu perfil
    | - Modificar os seus próprios dados
    |
    */

    $canManageOwnData = $isAuthenticated;


    /*
    |--------------------------------------------------------------------------
    | CONFIGURAÇÕES DO SISTEMA
    |--------------------------------------------------------------------------
    |
    | Apenas Admin.
    |
    */

    $canManageSystemSettings = $isAdmin;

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

<div class="sidebar" id="sidebar">


    <!-- =====================================================
         ACCUEIL / HOME
    ====================================================== -->

    <a href="{{ route('home.welcome') }}">
        <span class="icon">🏠</span>
        {{ __('messages.Home') }}
    </a>

    <hr>


    <!-- =====================================================
         UTILISATEURS
         ADMIN + DIRECTION + SECRETÁRIO ADMINISTRATIVO
    ====================================================== -->

    @if($canManageUsers)

        <a
            class="has-submenu"
            onclick="toggleSubmenu(this)"
        >
            <span class="icon">👤</span>
            {{ __('messages.User') }}
        </a>

        <div class="submenu">

            <!-- Pesquisar utilizadores -->

            <a href="{{ route('users.search') }}">
                <i class="fas fa-search"></i>
                {{ __('messages.Search') }}
            </a>


            <!-- Criar utilizador -->

            <a href="{{ route('users.create') }}">
                <i class="fas fa-user-plus"></i>
                {{ __('messages.Create') }}
            </a>


            <!-- Lista de utilizadores -->

            <a href="{{ route('users.listusers') }}">
                <i class="fas fa-users"></i>
                {{ __('messages.List') }}
            </a>


            <!-- Direitos
                 Apenas Admin -->

            @if($isAdmin)

                <a href="{{ route('users.droits') }}">
                    <i class="fas fa-key"></i>
                    {{ __('messages.Rights') }}
                </a>

            @endif

        </div>

        <hr>

    @endif


    <!-- =====================================================
         PERMISSIONS
         APENAS ADMIN
    ====================================================== -->

    @if($canManagePermissions)

        <a
            class="has-submenu"
            onclick="toggleSubmenu(this)"
        >
            <span class="icon">
                <i class="fas fa-shield-alt"></i>
            </span>

            {{ __('messages.Permissions') }}
        </a>


        <div class="submenu">

            <!-- Direction -->

            <a href="{{ route('users.droitDirection') }}">
                <i class="fas fa-key"></i>
                {{ __('messages.Direction') }}
            </a>


            <!-- Professor -->

            <a href="{{ route('users.droitProfessor') }}">
                <i class="fas fa-key"></i>
                {{ __('messages.Professor') }}
            </a>


            <!-- Parent -->

            <a href="{{ route('users.droitParent') }}">
                <i class="fas fa-key"></i>
                {{ __('messages.Parent') }}
            </a>


            <!-- Eleve -->

            <a href="{{ route('users.droitEleve') }}">
                <i class="fas fa-key"></i>
                {{ __('messages.Student') }}
            </a>

        </div>

        <hr>

    @endif


    <!-- =====================================================
         ESTATÍSTICAS
         ADMIN + DIRECTION
    ====================================================== -->

    @if($canViewStatistics)

        <a
            class="has-submenu"
            onclick="toggleSubmenu(this)"
        >
            <span class="icon">📊</span>

            {{ __('messages.statistics') }}
        </a>


        <div class="submenu">

            <!-- Sala / Edifício -->

            <a href="{{ route('estatistics.salasporedificio') }}">
                <i class="fas fa-search"></i>
                Salle / Bâtiment
            </a>


            <!-- Professor / Matéria -->

            <a href="{{ route('estatistics.professorpormatiere') }}">
                <i class="fas fa-user-graduate"></i>
                Professeur / Matière
            </a>


            <!-- Eventos / Sala -->

            <a href="{{ route('estatistics.eventosporsala') }}">
                <i class="fas fa-calendar-alt"></i>
                Événement / Salle
            </a>

        </div>

        <hr>

    @endif



    @if($canViewReports)

    <a
        class="has-submenu"
        onclick="toggleSubmenu(this)"
    >
        <span class="icon">📑</span>

        {{ __('messages.Reports') }}
    </a>

    <div class="submenu">

        <a href="#">
            <i class="fas fa-chart-line"></i>
            Dashboard
        </a>

       <a href="{{ route('reports.academic.index') }}">
            <i class="fas fa-graduation-cap"></i>
            Académicos
        </a>

        <a href="{{ route('reports.attendance.assidIndex') }}">
            <i class="fas fa-user-check"></i>
            Assiduidade
        </a>

        <a href="#">
            <i class="fas fa-users"></i>
            Alunos
        </a>

        <a href="#">
            <i class="fas fa-school"></i>
            Turmas
        </a>

        <a href="#">
            <i class="fas fa-chalkboard-teacher"></i>
            Professores
        </a>

    </div>

    <hr>

@endif


    <!-- =====================================================
         LOGS
         ADMIN + DIRECTION
    ====================================================== -->

    @if($canViewLogs)

        <a
            class="has-submenu"
            onclick="toggleSubmenu(this)"
        >

            <span class="icon">⚙️</span>

            {{ __('messages.Logs') }}

        </a>


        <div class="submenu">

            <!-- Logs Admin -->

            <a
                href="{{ route('userlogs.admin') }}"
                title="Ver logs de Admin"
            >
                <i class="fas fa-user-shield"></i>
                Admin
            </a>


            <!-- Logs Direction -->

            <a
                href="{{ route('userlogs.direction') }}"
                title="Ver logs da Direção"
            >
                <i class="fas fa-chalkboard-teacher"></i>
                {{ __('messages.Direction') }}
            </a>


            <!-- Logs Professor -->

            <a
                href="{{ route('userlogs.professeur') }}"
                title="Ver logs de Professores"
            >
                <i class="fas fa-user-graduate"></i>
                {{ __('messages.Professor') }}
            </a>


            <!-- Logs Parent -->

            <a
                href="{{ route('userlogs.parent') }}"
                title="Ver logs dos Pais"
            >
                <i class="fas fa-user-friends"></i>
                {{ __('messages.Parent') }}
            </a>


            <!-- Logs Eleve -->

            <a
                href="{{ route('userlogs.eleve') }}"
                title="Ver logs dos Alunos"
            >
                <i class="fas fa-user"></i>
                {{ __('messages.Student') }}
            </a>

        </div>

        <hr>

    @endif


    <!-- =====================================================
         SETTINGS
         TODOS OS UTILIZADORES AUTENTICADOS
    ====================================================== -->

    @if($canManageOwnData)

        <a
            class="has-submenu"
            onclick="toggleSubmenu(this)"
        >

            <span class="icon">
                ⚙️
            </span>

            Settings

        </a>


        <div class="submenu">


            <!-- =================================================
                 MEUS DADOS
            ================================================== -->

            <a href="{{ route('users.show', $user->id) }}">

                <i class="fas fa-user"></i>

                Dados

            </a>


            <!-- =================================================
                 EDITAR MEUS DADOS
            ================================================== -->

            <a href="{{ route('users.edit', $user->id) }}">

                <i class="fas fa-user-edit"></i>

                Editar

            </a>


            <!-- =================================================
                 CONFIGURAÇÕES GERAIS
                 APENAS ADMIN
            ================================================== -->

            @if($canManageSystemSettings)

                <a href="{{ route('home.settings') }}">

                    <i class="fas fa-cog"></i>

                    Configurações

                </a>

            @endif


            <!-- =================================================
                 SAIR
            ================================================== -->

            <a href="{{ route('home.sair') }}">

                <i class="fas fa-sign-out-alt"></i>

                Sair

            </a>

        </div>

        <hr>

    @endif


</div>


<!-- =========================================================
     JAVASCRIPT DO MENU
========================================================= -->

<script>

function toggleMenu() {

    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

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
| FECHAR MENU CLICANDO NO OVERLAY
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


/*
|--------------------------------------------------------------------------
| SUBMENU
|--------------------------------------------------------------------------
*/

function toggleSubmenu(element) {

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

</script>