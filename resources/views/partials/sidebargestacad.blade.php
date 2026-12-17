

@php

$user = auth()->guard('web')->user();

$eleve = null;

if (
    !$user &&
    session('eleve_authenticated') === true &&
    session()->has('eleve_id')
) {
    $eleve = \App\Models\Eleve::find(session('eleve_id'));
}

$isEleve = $eleve !== null;

$perfilAtual = $isEleve ? 'Eleve' : ($user?->function ?? null);

$isAdmin = $perfilAtual === 'Admin';
$isDirection = $perfilAtual === 'Direction';
$isSeDirection = $perfilAtual === 'Se_Direction';
$isSeAdministratif = $perfilAtual === 'Se_Administratif';
$isSeFinancier = $perfilAtual === 'Se_Financier';
$isProfesseur = $perfilAtual === 'Professeur';
$isParent = $perfilAtual === 'Parent';

/*
|--------------------------------------------------------------------------
| GESTÃO ACADÉMICA
|--------------------------------------------------------------------------
| Gestão: Admin e Secretário Administrativo
*/

$canManageAcademic = in_array($perfilAtual, [
    'Admin',
    'Se_Administratif'
], true);

/*
|--------------------------------------------------------------------------
| CONSULTA DA GESTÃO ACADÉMICA
|--------------------------------------------------------------------------
| Inclui o aluno, que terá permissões de consulta limitadas.
*/

$canViewAcademic = in_array($perfilAtual, [
    'Admin',
    'Se_Administratif',
    'Se_Financier',
    'Se_Direction',
    'Direction',
    'Eleve'
], true);

/*
|--------------------------------------------------------------------------
| NOTAS
|--------------------------------------------------------------------------
*/

$canManageGrades = in_array($perfilAtual, [
    'Admin',
    'Se_Administratif',
    'Professeur'
], true);

/*
|--------------------------------------------------------------------------
| ASSIDUIDADE
|--------------------------------------------------------------------------
*/

$canManageAttendance = in_array($perfilAtual, [
    'Admin',
    'Direction',
    'Se_Pedagogique',
    'Professeur'
], true);

/*
|--------------------------------------------------------------------------
| INSCRIÇÕES
|--------------------------------------------------------------------------
*/

$canManageInscription = in_array($perfilAtual, [
    'Admin',
    'Se_Administratif'
], true);

$canViewInscription = in_array($perfilAtual, [
    'Admin',
    'Se_Administratif',
    'Se_Financier',
    'Se_Direction',
    'Direction'
], true);

/*
|--------------------------------------------------------------------------
| CHAT
|--------------------------------------------------------------------------
*/

$canChatParent = $user && $user->chat_parent == 1;
$canChatProfessor = $user && $user->chat_professor == 1;

$canChatDirection = $user && (
    in_array($perfilAtual, [
        'Admin',
        'Direction',
        'Se_Direction',
        'Se_Administratif',
        'Se_Financier',
        'Se_Pedagogique',
    ], true) || $user->chat_direction == 1
);

@endphp


<!-- Overlay pour fermer le menu en cliquant à l'extérieur -->
<div class="overlay" id="overlay" onclick="toggleMenu()"></div>

<div class="sidebar" id="sidebar">
    <!-- Accueil -->
    <a href="{{ route('home.welcome') }}">
        <span class="icon">🏠</span> {{ __('messages.Home') }}
    </a>
    <hr>

    <!-- Edifícios -->
    @if($canViewAcademic)
        <a class="has-submenu" onclick="toggleSubmenu(this)"><span class="icon">🏢</span> {{ __('messages.buildings') }}</a>
        <div class="submenu">
            <a href="{{ route('edificios.search') }}"><i class="fas fa-search"></i> {{ __('messages.Search') }}</a>

            @if($canManageAcademic)
                <a href="{{ route('edificios.create') }}"><i class="fas fa-plus"></i> {{ __('messages.Create') }}</a>
            @endif

            <a href="{{ route('edificios.listedificios') }}"><i class="fas fa-list"></i> {{ __('messages.List') }}</a>
        </div>
        <hr>
    @endif

        <!-- Salas -->
    @if($canViewAcademic)
    <a class="has-submenu" onclick="toggleSubmenu(this)"><span class="icon">🏫</span> {{ __('messages.Room') }}</a>
    <div class="submenu">
        <a href="{{ route('salas.search') }}"><i class="fas fa-search"></i> {{ __('messages.Search') }}</a>

        @if($canManageAcademic)
            <a href="{{ route('salas.create') }}"><i class="fas fa-plus"></i> {{ __('messages.Create') }}</a>
        @endif

        <a href="{{ route('salas.listsalas') }}"><i class="fas fa-list"></i> {{ __('messages.List') }}</a>
    </div>
    <hr>
    @endif


    <!-- Classes -->
    @if($canViewAcademic)
    <a class="has-submenu" onclick="toggleSubmenu(this)"><span class="icon">📖</span> {{ __('messages.classes') }}</a>
    <div class="submenu">
        <a href="{{ route('classes.search') }}"><i class="fas fa-search"></i> {{ __('messages.Search') }}</a>

        @if($canManageAcademic)
            <a href="{{ route('classes.create') }}"><i class="fas fa-plus"></i> {{ __('messages.Create') }}</a>
        @endif

        <a href="{{ route('classes.listclasses') }}"><i class="fas fa-list"></i> {{ __('messages.List') }}</a>
    </div>
    <hr>
    @endif


    <!-- Matiere -->
    @if($canViewAcademic)
    <a class="has-submenu" onclick="toggleSubmenu(this)"><span class="icon">📖</span> {{ __('messages.subjects') }}</a>
    <div class="submenu">
        <a href="{{ route('matieres.search') }}"><i class="fas fa-search"></i> {{ __('messages.Search') }}</a>

        @if($canManageAcademic)
            <a href="{{ route('matieres.create') }}"><i class="fas fa-plus"></i> {{ __('messages.Create') }}</a>
        @endif

        <a href="{{ route('matieres.listmatieres') }}"><i class="fas fa-list"></i> {{ __('messages.List') }}</a>
    </div>
    <hr>
    @endif


    <!-- Parents -->
    @if($canViewAcademic && !$isEleve)
    <a class="has-submenu" onclick="toggleSubmenu(this)">
        <span class="icon"><i class="fas fa-user-friends"></i></span> {{ __('messages.Parent') }}
    </a>

    <div class="submenu">
        <a href="#"><i class="fas fa-search"></i> {{ __('messages.Search') }}</a>

        <a href="{{ route('parent.listparent') }}"><i class="fas fa-list"></i> {{ __('messages.List') }}</a>

        @if($canChatParent)
            <a href="{{ route('spaces.parent') }}"><i class="fas fa-comments"></i> {{ __('messages.Chat') }}</a>
        @endif
    </div>
    <hr>
    @endif


    <!-- Professores -->
    @if($canViewAcademic && !$isEleve)
    <a class="has-submenu" onclick="toggleSubmenu(this)">
        <span class="icon">👨‍🏫</span> {{ __('messages.Professor') }}
    </a>

    <div class="submenu">

        <a href="#">
            <i class="fas fa-search"></i> {{ __('messages.Search') }}
        </a>

        <a href="{{ route('professors.listprofessors') }}">
            <i class="fas fa-list"></i> {{ __('messages.List') }}
        </a>

        <a href="{{ route('professors.affectprofessor') }}">
            <i class="fas fa-user-plus"></i> {{ __('messages.Affect Professor') }}
        </a>

        @if($canChatProfessor)
            <a href="{{ route('spaces.professor') }}">
                <i class="fas fa-comments"></i> {{ __('messages.Chat') }}
            </a>
        @endif

    </div>

    <hr>
    @endif


    <!-- Élèves -->
    @if($canViewAcademic && !$isEleve)
    <a class="has-submenu" onclick="toggleSubmenu(this)">
        <span class="icon"><i class="fas fa-user-graduate"></i></span> {{ __('messages.Student') }}
    </a>

    <div class="submenu">

        <a href="{{ route('eleves.search') }}">
            <i class="fas fa-search"></i> {{ __('messages.Search') }}
        </a>

        @if($canManageAcademic)
            <a href="{{ route('eleves.create') }}">
                <i class="fas fa-user-plus"></i> {{ __('messages.Create') }}
            </a>
        @endif

        <a href="{{ route('eleves.listeleves') }}">
            <i class="fas fa-users"></i> {{ __('messages.List') }}
        </a>

    </div>
    <hr>
    @endif


    <!-- Inscrições -->
    @if($canViewInscription)
    <a class="has-submenu" onclick="toggleSubmenu(this)">
        <span class="icon"><i class="fas fa-user-graduate"></i></span> {{ __('messages.Inscription') }}
    </a>

    <div class="submenu">

        <a href="#">
            <i class="fas fa-search"></i> {{ __('messages.Search') }}
        </a>

        @if($canManageInscription)
            <a href="{{ route('inscriptions.create') }}">
                <i class="fas fa-user-plus"></i> {{ __('messages.Create') }}
            </a>
        @endif

        <a href="{{ route('inscriptions.index') }}">
            <i class="fas fa-users"></i> {{ __('messages.List') }}
        </a>

        @if($canManageInscription)
            <a href="{{ route('annees-scolaires.index') }}">
                <i class="fas fa-user-plus"></i> {{ __('messages.Academic Year') }}
            </a>
        @endif

    </div>
    <hr>
    @endif


    
    <!-- Notes -->
    @if($canManageGrades || $isEleve)
        <a class="has-submenu" onclick="toggleSubmenu(this)">
            <span class="icon"><i class="fas fa-chart-line"></i></span> {{ __('messages.Grades') }}
        </a>

        <div class="submenu">

            @if($canManageGrades)
                <a href="{{ route('notes.confirm.access.form') }}">
                    <i class="fas fa-file-alt"></i> {{ __('messages.Create') }}
                </a>
            @endif

            @if($isEleve)
                <a href="{{ route('aluno.notas') }}">
                    Notes
                </a>
            @else
                <a href="{{ route('notes.listenotes') }}">
                    Notes
                </a>
            @endif
            
        </div>
        <hr>
    @endif

    <!-- Falta -->
    @if($canManageAttendance || $isEleve )
        <a class="has-submenu" onclick="toggleSubmenu(this)">
            <span class="icon"><i class="fas fa-chart-line"></i></span> {{ __('messages.Attendance') }}
        </a>

        <div class="submenu">

            <a href="#">
                <i class="fas fa-search"></i> {{ __('messages.Search') }}
            </a>

            @if($canManageAttendance)
                <a href="{{ route('attendance.create') }}">
                    <i class="fas fa-file-alt"></i> {{ __('messages.Create') }}
                </a>
            @endif

            <a href="{{ route('attendance.listAttendance') }}">
                <i class="fas fa-address-book"></i> {{ __('messages.List') }}
            </a>

        </div>
        <hr>
    @endif

</div>

