<?php

use App\Http\Controllers\AnuncioController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\AlunoAuthenticatedSessionController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EdificioController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\ProgeventController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserLogController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\SpacePostController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\SpaceCommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\AnneeScolaireController;
use App\Http\Controllers\UserMatiereController;
use App\Http\Controllers\ReportController;



// ==================== ROTAS PÚBLICAS ====================
Route::get('/', [UserController::class, 'index'])->name('home.index');

// Login/Registro
Route::get('/login', [AuthenticatedSessionController::class,'create',])->name('login');

Route::post('/login', [AuthenticatedSessionController::class,'store',])->name('login.submit');

Route::post('/register', [UserController::class, 'storeSignup'])->name('register');
Route::get('/sair', [UserController::class, 'sair'])->name('home.sair');

// Páginas informativas (públicas)
Route::get('/contact', [UserController::class, 'contact'])->name('home.contact');
Route::get('/about', [UserController::class, 'about'])->name('home.about');
Route::get('/services', [UserController::class, 'services'])->name('home.services');

Route::middleware('aluno.auth')->group(function () {
    Route::get('/aluno/painel', function () {
        $eleve = \App\Models\Eleve::findOrFail(
            session('eleve_id')
        );

        return view('eleves.painel', compact('eleve'));
    })->name('eleves.painel');
});

// =====================================================
// ESPAÇOS PARTILHADOS DO SMARTSCHOOL
// =====================================================

Route::middleware(['smartschool.auth'])->group(function () {

    // Página principal
    Route::get('/welcome', [
        UserController::class,
        'welcome'
    ])->name('home.welcome');

    // Gestão académica
    Route::get('/home/gestacad', [
        UserController::class,
        'gestacad'
    ])->name('home.gestacad');

    // Gestão de eventos
    Route::get('/home/gesteventos', [
        UserController::class,
        'gesteventos'
    ])->name('home.gesteventos');

    // Anuncios
    Route::get('/anuncios/search', [AnuncioController::class, 'search'])->name('anuncios.search');
    Route::get('/anuncios/anuncios/list', [AnuncioController::class, 'listAnuncio'])->name('anuncios.listanuncios');
    Route::get('/anuncios/show/{id}', [AnuncioController::class, 'show'])->name('anuncios.show');

});


// =====================================================
// WELCOME - TODOS OS UTILIZADORES AUTENTICADOS
// =====================================================


// ==================== ROTAS PROTEGIDAS (auth) ====================
Route::middleware(['auth'])->group(function () 
{

    // Gestão de utilizadores
    Route::get('/home/settings', [
    UserController::class,
    'settings'
    ])->name('home.settings');

    // Gestão de chat
    Route::get('/home/gestchat', [
        UserController::class,
        'gestchat'
    ])->name('home.gestchat');

    // Dashboard / Home
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/home/acessrapide', [UserController::class, 'acessrapide'])->name('home.acessrapide');
    
    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Users
    Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/listusers', [UserController::class, 'listusers'])->name('users.listusers');
    Route::get('/users/show/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/edit/{user}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/update/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/destroy/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/export', [UserController::class, 'export'])->name('users.export');

    Route::resource('user-matieres', UserMatiereController::class);
    
    // Professores
    Route::get('/professors/search', [ProfessorController::class, 'search'])->name('professors.search');
    Route::get('/professors', [ProfessorController::class, 'listprofessors'])->name('professors.listprofessors');
    Route::get('/professors/export', [ProfessorController::class, 'export']) ->name('professors.export');
    Route::get('/professors/affectprofessor', [ProfessorController::class, 'affectprofessor'])->name('professors.affectprofessor');
    Route::post('/professors/affectation', [ProfessorController::class, 'store'])->name('professors.affectation.store');

    // Rotas de direitos dos usuários
    Route::get('/users/droit', [UserController::class, 'droit'])->name('users.droits');
    Route::get('/users/droitDirection', [UserController::class, 'droitDirection'])->name('users.droitDirection');
    Route::get('/users/droitParent', [UserController::class, 'droitParent'])->name('users.droitParent');
    Route::get('/users/droitEleve', [UserController::class, 'droitEleve'])->name('users.droitEleve');
    Route::get('/users/droitProfessor', [UserController::class, 'droitProfessor'])->name('users.droitProfessor');
    Route::get('/users/showPermission/{user}', [UserController::class, 'showPermission'])->name('users.showPermission');
    Route::get('/users/showPerDirection/{user}', [UserController::class, 'showPerDirection'])->name('users.showPerDirection');
    Route::get('/users/showPerParent/{user}', [UserController::class, 'showPerParent'])->name('users.showPerParent');
    Route::get('/users/showPerEleve/{user}', [UserController::class, 'showPerEleve'])->name('users.showPerEleve');
    Route::get('/users/showPerProfessor/{user}', [UserController::class, 'showPerProfessor'])->name('users.showPerProfessor');
    Route::put('/users/chatUpdate/{user}', [UserController::class, 'chatUpdate'])->name('users.chatUpdate');

    // Alunos
    // ==========================================================
    Route::get('/eleve/search',[EleveController::class, 'search'])->name('eleves.search');
    Route::get('/eleve/create',[EleveController::class, 'create'])->name('eleves.create');
    Route::post('/eleve/store',[EleveController::class, 'store'])->name('eleves.store');
    Route::get('/eleve/listeleve',[EleveController::class, 'listeleves'])->name('eleves.listeleves');
    Route::get('/eleve/show/{eleve}',[EleveController::class, 'show'])->name('eleves.show');
    Route::get('/eleve/edit/{eleve}',[EleveController::class, 'edit'])->name('eleves.edit');
    Route::put('/eleve/update/{eleve}',[EleveController::class, 'update'])->name('eleves.update');
    Route::delete('/eleve/destroy/{eleve}',[EleveController::class, 'destroy'])->name('eleves.destroy');
    Route::post('/eleve/export',[EleveController::class, 'export'])->name('eleves.export');
    Route::get('/eleve/notes/{id}',[EleveController::class, 'notes'])->name('eleves.notes');
    Route::get('/eleve/export-boletim/{id}',[EleveController::class, 'exportBoletim'])->name('eleves.exportBoletim');
    Route::get('/eleve/classe/{id}',[EleveController::class, 'getElevesByClasse'])->name('eleves.byClasse');

    // Notas
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes/store', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/matieres-by-classe/{classe}',[NoteController::class, 'getMatieresByClasse'])->name('notes.matieres.by.classe');
    Route::get('/notes/export-bulletin/{eleveId}', [NoteController::class, 'exportBulletin'])->name('notes.exportBulletin');
    Route::get('/notes/bulletin/pdf/{eleveId}', [NoteController::class, 'exportBulletinPdf'])->name('notes.exportBulletinPdf');

    
    Route::get('/notes/confirm-access', [NoteController::class, 'showConfirmAccess'])->name('notes.confirm.access.form');
    Route::post('/notes/confirm-access', [NoteController::class, 'verifyAccess'])->name('notes.confirm.access');

    Route::get('/matieres-by-niveau/{niveau}', [MatiereController::class, 'getMatieresByNiveau']);
    Route::get('/notes', [NoteController::class, 'listenotes'])->name('notes.listenotes');
    Route::get('/eleves/{id}/notes/edit', [NoteController::class, 'editByEleve'])->name('notes.edit');
    Route::post('/eleves/{id}/notes/update', [NoteController::class, 'updateByEleve'])->name('notes.update');
    Route::get('/notes/bulletin/pdf/{eleveId}', [NoteController::class, 'exportBulletinPdf'])->name('notes.exportBulletinPdf');

    // Responsáveis
    Route::get('/parent/search', [ParentController::class, 'search'])->name('parent.search');
    Route::get('/parent/listparent', [ParentController::class, 'listparents'])->name('parent.listparent');
    Route::put('/parent/update/{user}', [ParentController::class, 'update'])->name('parent.update');
    Route::get('/parent/show/{user}', [ParentController::class, 'show'])->name('parent.show');
    Route::get('/parent/edit/{user}', [ParentController::class, 'edit'])->name('parent.edit');
    Route::post('/parent/export', [ParentController::class, 'export'])->name('parent.export');

    // Edifícios
    Route::get('/edificios/search', [EdificioController::class, 'search'])->name('edificios.search');
    Route::get('/edificios/create', [EdificioController::class, 'create'])->name('edificios.create');
    Route::post('/edificios/store', [EdificioController::class, 'store'])->name('edificios.store');
    Route::get('/edificios/listedificios', [EdificioController::class, 'listedificios'])->name('edificios.listedificios');
    Route::get('/edificios/show/{edificio}', [EdificioController::class, 'show'])->name('edificios.show');
    Route::get('/edificios/edit/{edificio}', [EdificioController::class, 'edit'])->name('edificios.edit');
    Route::put('/edificios/update/{edificio}', [EdificioController::class, 'update'])->name('edificios.update');
    Route::delete('/edificios/destroy/{edificio}', [EdificioController::class, 'destroy'])->name('edificios.destroy');
    Route::post('/edificios/export', [EdificioController::class, 'export'])->name('edificios.export');

    // Salas
    Route::get('/salas/search', [SalaController::class, 'search'])->name('salas.search');
    Route::get('/salas/create', [SalaController::class, 'create'])->name('salas.create');
    Route::post('/salas/store', [SalaController::class, 'store'])->name('salas.store');
    Route::get('/salas/listsalas', [SalaController::class, 'listsalas'])->name('salas.listsalas');
    Route::get('/salas/show/{sala}', [SalaController::class, 'show'])->name('salas.show');
    Route::get('/salas/edit/{sala}', [SalaController::class, 'edit'])->name('salas.edit');
    Route::put('/salas/update/{sala}', [SalaController::class, 'update'])->name('salas.update');
    Route::delete('/salas/destroy/{sala}', [SalaController::class, 'destroy'])->name('salas.destroy');
    Route::post('/salas/export', [SalaController::class, 'export'])->name('salas.export');

    // Classes
    Route::get('/classes/search', [ClasseController::class, 'search'])->name('classes.search');
    Route::get('/classes/create', [ClasseController::class, 'create'])->name('classes.create');
    Route::post('/classes/store', [ClasseController::class, 'store'])->name('classes.store');
    Route::get('/classes/listclasses', [ClasseController::class, 'listclasses'])->name('classes.listclasses');
    Route::get('/classes/show/{classe}', [ClasseController::class, 'show'])->name('classes.show');
    Route::get('/classes/edit/{classe}', [ClasseController::class, 'edit'])->name('classes.edit');
    Route::put('/classes/update/{classe}', [ClasseController::class, 'update'])->name('classes.update');
    Route::delete('/classes/destroy/{classe}', [ClasseController::class, 'destroy'])->name('classes.destroy');
    Route::post('/classes/export', [ClasseController::class, 'export'])->name('classes.export');


    // Disciplinas
    Route::get('/matieres/search', [MatiereController::class, 'search'])->name('matieres.search');
    Route::get('/matieres/create', [MatiereController::class, 'create'])->name('matieres.create');
    Route::post('/matieres/store', [MatiereController::class, 'store'])->name('matieres.store');
    Route::get('/matieres/listmaterias', [MatiereController::class, 'listmatieres'])->name('matieres.listmatieres');
    Route::get('/matieres/show/{matiere}', [MatiereController::class, 'show'])->name('matieres.show');
    Route::get('/matieres/edit/{matiere}', [MatiereController::class, 'edit'])->name('matieres.edit');
    Route::put('/matieres/update/{matiere}', [MatiereController::class, 'update'])->name('matieres.update');
    Route::delete('/matieres/destroy/{matiere}', [MatiereController::class, 'destroy'])->name('matieres.destroy');
    Route::post('/matieres/export', [MatiereController::class, 'export'])->name('matieres.export');

    // Eventos
    Route::get('/events/search', [EventsController::class, 'search'])->name('events.search');
    Route::get('/events/create', [EventsController::class, 'create'])->name('events.create');
    Route::post('/events/store', [EventsController::class, 'store'])->name('events.store');
    Route::get('/events/listevents', [EventsController::class, 'listevents'])->name('events.listevents');
    Route::get('/events/show/{event}', [EventsController::class, 'show'])->name('events.show');
    Route::get('/events/edit/{event}', [EventsController::class, 'edit'])->name('events.edit');
    Route::put('/events/update/{event}', [EventsController::class, 'update'])->name('events.update');
    Route::delete('/events/destroy/{event}', [EventsController::class, 'destroy'])->name('events.destroy');
    Route::post('/events/export', [EventsController::class, 'export'])->name('events.export');
    Route::get('/events/matieres-by-classe/{classe}', [EventsController::class, 'getMatieresBClasse']
);

    // Programação de Eventos
    Route::get('/progevents/search', [ProgeventController::class, 'search'])->name('progevents.search');
    Route::get('/progevents/create', [ProgeventController::class, 'create'])->name('progevents.create');
    Route::post('/progevents/store', [ProgeventController::class, 'store'])->name('progevents.store');
    Route::get('/progevents/listprogevents', [ProgeventController::class, 'listprogevents'])->name('progevents.listprogevents');
    Route::get('/progevents/show/{progevent}', [ProgeventController::class, 'show'])->name('progevents.show');
    Route::get('/progevents/edit/{progevent}', [ProgeventController::class, 'edit'])->name('progevents.edit');
    Route::put('/progevents/update/{progevent}', [ProgeventController::class, 'update'])->name('progevents.update');
    Route::delete('/progevents/destroy/{progevent}', [ProgeventController::class, 'destroy'])->name('progevents.destroy');
    Route::post('/progevents/export', [ProgeventController::class, 'export'])->name('progevents.export');

    // Alunos
    Route::get('/eleves/search', [EleveController::class, 'search'])->name('eleves.search');
    Route::get('/eleves/create', [EleveController::class, 'create'])->name('eleves.create');
    Route::post('/eleves/store', [EleveController::class, 'store'])->name('eleves.store');
    Route::get('/eleves/listeleves', [EleveController::class, 'listeleves'])->name('eleves.listeleves');
    Route::get('/eleves/show/{eleve}', [EleveController::class, 'show'])->name('eleves.show');
    Route::get('/eleves/edit/{eleve}', [EleveController::class, 'edit'])->name('eleves.edit');
    Route::put('/eleves/update/{eleve}', [EleveController::class, 'update'])->name('eleves.update');
    Route::delete('/eleves/destroy/{eleve}', [EleveController::class, 'destroy'])->name('eleves.destroy');
    Route::post('/eleves/export', [EleveController::class, 'export'])->name('eleves.export');
    Route::get('/eleves-by-classe/{id}', [EleveController::class, 'getElevesByClasse']);
    Route::get('/listenotes', [EleveController::class, 'index'])->name('notes.listenotes');
    Route::get('/eleves/{id}/notes', [EleveController::class, 'notes'])->name('notes.notesEleves');
    Route::get('/eleves/{id}/export-boletim', [EleveController::class, 'exportBoletim'])->name('eleves.exportBoletim');


    // Inscrições
    Route::get('/inscriptions', [InscriptionController::class, 'index']) ->name('inscriptions.index');
    Route::get('/inscriptions/create', [InscriptionController::class, 'create']) ->name('inscriptions.create');
    Route::post('/inscriptions', [InscriptionController::class, 'store']) ->name('inscriptions.store');
    Route::get('/inscriptions/classes/{level}', [InscriptionController::class, 'classesByLevel']) ->name('inscriptions.classes');
    Route::get('/inscriptions/students/{classe}', [InscriptionController::class, 'studentsByClasse']) ->name('inscriptions.students');
    Route::get('/inscriptions/{inscription}/receipt',[InscriptionController::class, 'receipt'])->name('inscriptions.receipt');

    // IMPORTANTE: antes de /{inscription}
    Route::get('/inscriptions/student-by-matricula', [InscriptionController::class, 'studentByMatricula'])
        ->name('inscriptions.student-by-matricula');

    Route::get('/inscriptions/{inscription}', [InscriptionController::class, 'show'])
        ->name('inscriptions.show');

    Route::get('/inscriptions/{inscription}/edit', [InscriptionController::class, 'edit'])
        ->name('inscriptions.edit');

    Route::put('/inscriptions/{inscription}', [InscriptionController::class, 'update'])
        ->name('inscriptions.update');

    Route::delete('/inscriptions/{inscription}', [InscriptionController::class, 'destroy'])
        ->name('inscriptions.destroy');


    // Anos Académicos ////////////////////////////////
    //Route::resource('annees-scolaires', AnneeScolaireController::class);


// ============================================================
// ANOS ACADÉMICOS / ANOS LETIVOS
// ============================================================

// LISTAR
Route::get(
    '/annees-scolaires',
    [AnneeScolaireController::class, 'index']
)->name('annees-scolaires.index');


// FORMULÁRIO DE CRIAÇÃO
Route::get(
    '/annees-scolaires/create',
    [AnneeScolaireController::class, 'create']
)->name('annees-scolaires.create');


// GUARDAR NOVO ANO LETIVO
Route::post(
    '/annees-scolaires',
    [AnneeScolaireController::class, 'store']
)->name('annees-scolaires.store');


// MOSTRAR ANO LETIVO
Route::get(
    '/annees-scolaires/{anneeScolaire}',
    [AnneeScolaireController::class, 'show']
)->name('annees-scolaires.show');


// FORMULÁRIO DE EDIÇÃO
Route::get(
    '/annees-scolaires/{anneeScolaire}/edit',
    [AnneeScolaireController::class, 'edit']
)->name('annees-scolaires.edit');


// ATUALIZAR ANO LETIVO
Route::put(
    '/annees-scolaires/{anneeScolaire}',
    [AnneeScolaireController::class, 'update']
)->name('annees-scolaires.update');


// ATUALIZAR PARCIALMENTE
Route::patch(
    '/annees-scolaires/{anneeScolaire}',
    [AnneeScolaireController::class, 'update']
)->name('annees-scolaires.update.patch');


// ELIMINAR ANO LETIVO
Route::delete(
    '/annees-scolaires/{anneeScolaire}',
    [AnneeScolaireController::class, 'destroy']
)->name('annees-scolaires.destroy');


    // =====================================================
    // ATTENDANCE - CONTROLO DE ACESSO
    // =====================================================
    Route::get('/attendance/confirm-access', [AttendanceController::class, 'confirmAccess'])->name('attendance.confirm.access');
    Route::post('/attendance/verify-access', [AttendanceController::class, 'verifyAccess'] )->name('attendance.verify.access');

    // ATTENDANCE

    // Página de registo
    Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');

    // Guardar assiduidade
    Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');

    // Página da lista de assiduidade
    Route::get('/attendance', [AttendanceController::class, 'listAttendance'])->name('attendance.listAttendance');

    // Página de edição da assiduidade 
    Route::get('/attendance/{id}/edit', [AttendanceController::class, 'edit']) ->name('attendance.edit'); 

    // // Atualizar assiduidade 
    Route::put('/attendance/{id}', [AttendanceController::class, 'update']) ->name('attendance.update');

    // AJAX - Turmas por nível
    Route::get('/attendance/classes-by-niveau/{niveau}', [AttendanceController::class, 'getClassesByNiveau']);

    // AJAX - Matérias por nível
    Route::get('/attendance/matieres-by-niveau/{niveau}', [AttendanceController::class, 'getMatieresByNiveau']);

    // AJAX - Alunos por turma
    Route::get('/attendance/eleves-by-classe/{classe}', [AttendanceController::class, 'getElevesByClasse']);

    // AJAX - Lista de assiduidade por turma
    Route::get('/attendance/attendance-by-classe/{classe}', [AttendanceController::class, 'getAttendanceByClasse']);
    
    // Página de assiduidade para pais
    Route::middleware(['auth'])
    ->get(
        '/parent/attendance',
        [AttendanceController::class, 'parentAttendance']
    )
    ->name('parent.attendance');
    
    
    // Pais
    Route::get('/parents/search', [ParentController::class, 'search'])->name('parents.search');
    Route::get('/parents/create', [ParentController::class, 'create'])->name('parents.create');
    Route::post('/parents/store', [ParentController::class, 'store'])->name('parents.store');
    Route::get('/parents/listparents', [ParentController::class, 'listparents'])->name('parents.listparents');
    Route::get('/parents/show/{parent}', [ParentController::class, 'show'])->name('parents.show');
    Route::get('/parents/edit/{parent}', [ParentController::class, 'edit'])->name('parents.edit');
    Route::put('/parents/update/{parent}', [ParentController::class, 'update'])->name('parents.update');
    Route::delete('/parents/destroy/{parent}', [ParentController::class, 'destroy'])->name('parents.destroy');  
    Route::post('/parents/export', [ParentController::class, 'export'])->name('parents.export');

    // Estatísticas
    Route::get('/estatisticas/salas-por-edificio', [StatisticsController::class, 'salasPorEdificio'])->name('estatistics.salasporedificio');
    Route::get('/estatisticas/docentes-por-formacao', [StatisticsController::class, 'professorPorMatiere'])->name('estatistics.professorpormatiere');
    Route::get('/estatisticas/eventos-por-sala', [StatisticsController::class, 'eventosPorSala'])->name('estatistics.eventosporsala');

    /*
    |--------------------------------------------------------------------------
    | RELATÓRIOS
    |--------------------------------------------------------------------------
    */

    Route::prefix('reports')
    ->name('reports.')
    ->middleware('auth')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [ReportController::class, 'dashboard'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | ACADÉMICO
        |--------------------------------------------------------------------------
        */
        Route::prefix('academic')
            ->name('academic.')
            ->group(function () {

                Route::get('/', [ReportController::class, 'academic'])
                    ->name('index');

                Route::get('/average-class', [ReportController::class, 'averageClass'])
                    ->name('average.class');

                Route::get('/average-subject', [ReportController::class, 'averageSubject'])
                    ->name('average.subject');

                Route::get('/best-students', [ReportController::class, 'bestStudents'])
                    ->name('best.students');

                Route::get('/risk-students', [ReportController::class, 'riskStudents'])
                    ->name('risk.students');

                Route::get('/class-bulletins', [ReportController::class, 'classBulletins'])
                    ->name('class.bulletins');

                // PDF Reports
                Route::get('/best-students/pdf', [ReportController::class, 'bestStudentsPdf'])->name('best.students.pdf');

                Route::get('/risk-students/pdf', [ReportController::class, 'riskStudentsPdf'])->name('risk.students.pdf');

                Route::get('/average-class/pdf', [ReportController::class, 'academicAverageClassPdf'])->name('average.class.pdf');
                
                Route::get('/average-subject/pdf', [ReportController::class, 'averageSubjectPdf'])->name('average.subject.pdf');
            });

        /*
        |--------------------------------------------------------------------------
        | ASSIDUIDADE
        |--------------------------------------------------------------------------
        */
        Route::prefix('attendance')
        ->name('attendance.')
        ->group(function () {

            Route::get('/', [ReportController::class, 'attendanceIndex'])
                ->name('assidIndex');

            Route::get('/attendance-summary', [ReportController::class, 'attendanceSummary'])
                ->name('summary');

            Route::get('/absent-students', [ReportController::class, 'attendanceAbsentStudents'])
                ->name('absent.students');

            Route::get('/class', [ReportController::class, 'attendanceClass'])
                ->name('class');

            Route::get('/monthly', [ReportController::class, 'attendanceMonthly'])
                ->name('monthly');

            Route::get('/pdf', [ReportController::class, 'attendancePdf'])
                ->name('pdf');
            
            Route::get('/class/pdf', [ReportController::class, 'exportarPdf'])->name('class.pdf');
            
        });

        /*
        |--------------------------------------------------------------------------
        | ALUNOS
        |--------------------------------------------------------------------------
        */
        Route::prefix('students')
            ->name('students.')
            ->group(function () {

                Route::get('/', [ReportController::class, 'students'])
                    ->name('index');

                Route::get('/list', [ReportController::class, 'studentsList'])
                    ->name('list');

                Route::get('/active', [ReportController::class, 'studentsActive'])
                    ->name('active');

                Route::get('/inactive', [ReportController::class, 'studentsInactive'])
                    ->name('inactive');
            });

        /*
        |--------------------------------------------------------------------------
        | TURMAS
        |--------------------------------------------------------------------------
        */
        Route::prefix('classes')
            ->name('classes.')
            ->group(function () {

                Route::get('/', [ReportController::class, 'classes'])
                    ->name('index');

                Route::get('/list', [ReportController::class, 'classesList'])
                    ->name('list');

                Route::get('/performance', [ReportController::class, 'classesPerformance'])
                    ->name('performance');
            });

        /*
        |--------------------------------------------------------------------------
        | PROFESSORES
        |--------------------------------------------------------------------------
        */
        Route::prefix('teachers')
            ->name('teachers.')
            ->group(function () {

                Route::get('/', [ReportController::class, 'teachers'])
                    ->name('index');

                Route::get('/list', [ReportController::class, 'teachersList'])
                    ->name('list');

                Route::get('/subjects', [ReportController::class, 'teachersSubjects'])
                    ->name('subjects');

                Route::get('/workload', [ReportController::class, 'teachersWorkload'])
                    ->name('workload');
            });

        /*
        |--------------------------------------------------------------------------
        | AJAX
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/level/{level}/filters',
            [ReportController::class, 'getFiltersByLevel']
        )->name('filters.level');

        Route::get(
            '/classes-by-niveau/{level}',
            [ReportController::class, 'classesByNiveau']
        )->name('classes.by.niveau');

        Route::get(
            '/matieres-by-niveau/{level}',
            [ReportController::class, 'matieresByNiveau']
        )->name('matieres.by.niveau');

    });
    

    // Anúncios
    Route::get('/anuncios', [AnuncioController::class, 'anuncios'])->name('anuncios.anuncios');
    Route::get('/anuncios/create', [AnuncioController::class, 'create'])->name('anuncios.create');
    Route::post('/anuncios/store', [AnuncioController::class, 'store'])->name('anuncios.store');
    Route::get('/anuncios/edit/{id}', [AnuncioController::class, 'edit'])->name('anuncios.edit');
    Route::put('/anuncios/update/{anuncio}', [AnuncioController::class, 'update'])->name('anuncios.update');
    Route::delete('/anuncios/destroy/{anuncio}', [AnuncioController::class, 'destroy'])->name('anuncios.destroy');
    Route::post('/anuncios/export', [AnuncioController::class, 'export'])->name('anuncios.export');

    // Logs de Usuário
    Route::get('/userlogs/admin', [UserLogController::class, 'adminLogs'])->name('userlogs.admin');
    Route::get('/userlogs/direction', [UserLogController::class, 'directionLogs'])->name('userlogs.direction');
    Route::get('/userlogs/professeur', [UserLogController::class, 'professeurLogs'])->name('userlogs.professeur');
    Route::get('/userlogs/parent', [UserLogController::class, 'parentLogs'])->name('userlogs.parent');
    Route::get('/userlogs/eleve', [UserLogController::class, 'eleveLogs'])->name('userlogs.eleve');

    // Espaços (Chats)
    Route::get('/spaces', [SpaceController::class, 'lista'])->name('spaces.lista');
    Route::get('/spaces/create', [SpaceController::class, 'create'])->name('spaces.create');
    Route::post('/spaces', [SpaceController::class, 'store'])->name('spaces.store');

    // Rotas fixas (devem vir antes da rota dinâmica)
    Route::get('/spaces/professor-chat', [SpaceController::class, 'showProfessorChat'])->name('spaces.professor');
    Route::get('/spaces/parents-chat', [SpaceController::class, 'showParentChat'])->name('spaces.parent');
    Route::get('/spaces/direction-chat', [SpaceController::class, 'showDirectionChat'])->name('spaces.direction');
 
    // Rotas com parâmetros dinâmicos 
    Route::get('/spaces/{space}/edit', [SpaceController::class, 'edit'])->name('spaces.edit');
    Route::put('/spaces/{space}', [SpaceController::class, 'update'])->name('spaces.update');
    Route::get('/spaces/{space}', [SpaceController::class, 'show'])->name('spaces.show');
    Route::delete('/spaces/{space}', [SpaceController::class, 'destroy'])->name('spaces.destroy');

    // Rotas de mensagens e comentários
    Route::post('/spaces/{space}/message', [SpacePostController::class, 'store'])->name('spaces.message.store');
    Route::post('/spaces/posts/{post}/comment', [SpaceCommentController::class, 'store'])->name('spaces.comment.store');

    // Chat privado
    Route::get('/chat/parents', [MessageController::class, 'listPar']) ->name('chat.listParents');

    Route::get('/chat/professeurs', [MessageController::class, 'listProf']) ->name('chat.listProfesseurs');

    Route::get('/chat/admins', [MessageController::class, 'listAdmin']) ->name('chat.listAdmin');

    // abrir conversa com um user
    Route::get('/chat/{user}', [MessageController::class, 'show'])->name('chat.show');

    // enviar mensagem
    Route::post('/chat/{user}', [MessageController::class, 'send'])->name('chat.send');

    // Rota para exibir o horário dos professores
    


    // LISTA HORÁRIOS PROFESSORES
    Route::get('/horarios/professores', [HorarioController::class, 'scheduleProf'])->name('horarios.professores');

    // DOWNLOAD PDF INDIVIDUAL
    Route::get('/horarios/professor/{id}/download', [HorarioController::class, 'downloadSchedule'])->name('horarios.download');

    // DOWNLOAD PDF TODOS
    Route::get('/horarios/professores/download-all', [HorarioController::class, 'downloadAll'])->name('horarios.downloadAll');
                
    });

// Rota de logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');



// =====================================================
// AUTENTICAÇÃO EXCLUSIVA DOS ALUNOS
// =====================================================

// Formulário de autenticação
Route::get('/aluno/login', function () {

    // Se o aluno já estiver autenticado
    if (session()->has('eleve_id')) {
        return redirect()->route('eleves.painel');
    }

    return view('auth.aluno.login');

})->name('aluno.login');


// =====================================================
// AUTENTICAÇÃO EXCLUSIVA DOS ALUNOS
// =====================================================

Route::prefix('aluno')
    ->name('aluno.')
    ->group(function () {

        // Login
        Route::get('/login', [
            AlunoAuthenticatedSessionController::class,
            'create'
        ])->name('login');

        // Processar login
        Route::post('/login', [
            AlunoAuthenticatedSessionController::class,
            'store'
        ])->name('login.submit');

        // Rotas protegidas
        Route::middleware(['aluno.auth'])->group(function () {

            // Painel
            Route::get('/painel', function () {

                $eleve = \App\Models\Eleve::findOrFail(
                    session('eleve_id')
                );

                return view('eleves.painel', compact('eleve'));

            })->name('painel');

            // Logout
            Route::post('/logout', [
                AlunoAuthenticatedSessionController::class,
                'destroy'
            ])->name('logout');



            // =====================================================
            // PERFIL PESSOAL DOS ALUNOS
            // =====================================================

            // Consultar os próprios dados
            Route::get('/perfil', [
                EleveController::class,
                'meuPerfil'
            ])->name('perfil');

            // Formulário de edição
            Route::get('/perfil/editar', [
                EleveController::class,
                'editarMeuPerfil'
            ])->name('perfil.edit');

            // Guardar alterações
            Route::put('/perfil', [
                EleveController::class,
                'atualizarMeuPerfil'
            ])->name('perfil.update');

            // NOVA ROTA — NOTAS DO PRÓPRIO ALUNO
            Route::get('/minhas-notas', [EleveController::class, 'minhasNotas'])
                ->name('notas');

            // Exportar PDF do próprio aluno
            Route::get('/minhas-notas/exportar-pdf', [
                EleveController::class,
                'exportarMeuBoletim'
            ])->name('exportarBoletim');

        });

     });

require __DIR__.'/auth.php';

