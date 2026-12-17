<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classe;
use App\Models\Professor;
use App\Models\Matiere;
use App\Models\Inscription;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AttendanceController extends Controller
{

    /**
     * Mostrar formulário de confirmação de acesso.
     */
    public function verifyAccess(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password))
        {
            return back()->with(
                'error',
                'Palavra-passe incorreta.'
            );
        }

        session([
            'attendance_access_confirmed' => true,
            'attendance_access_time' => now()
        ]);

        return redirect()->route('attendance.create');
    }

    /**
     * Mostrar formulário de confirmação de acesso.
     */
    public function confirmAccess()
    {
        return view('attendance.confirm-access');
    }

    /**
     * Mostrar formulário de criação de assiduidade.
     */
    public function create()
{
    if (!session('attendance_access_confirmed'))
    {
        return redirect()
            ->route('attendance.confirm.access');
    }

    if (
        session('attendance_access_time') &&
        now()->diffInMinutes(
            session('attendance_access_time')
        ) > 30
    )
    {
        session()->forget([
            'attendance_access_confirmed',
            'attendance_access_time'
        ]);

        return redirect()
            ->route('attendance.confirm.access')
            ->with(
                'error',
                'A confirmação de identidade expirou. Confirme novamente.'
            );
    }

    $classes = Classe::all();
    $professors = Professor::all();
    $matieres = Matiere::all();

    $students = collect();

    return view('attendance.create', compact(
        'classes',
        'professors',
        'matieres',
        'students'
    ));
}


    /**
     * Lista os alunos de uma turma.
     */
    public function getAttendanceByClasse($classeId)
{
    $user = Auth::user();

    $query = Attendance::with([
        'eleve',
        'classe',
        'matiere',
        'user'
    ])->where('classe_id', $classeId);

    /*
    |--------------------------------------------------------------------------
    | GESTÃO TOTAL
    |--------------------------------------------------------------------------
    */
    $fullAccess = [
        'Admin',
        'Direction',
        'Se_Pedagogique'
    ];

    /*
    |--------------------------------------------------------------------------
    | APENAS CONSULTA
    |--------------------------------------------------------------------------
    */
    $readOnly = [
        'Se_Direction',
        'Se_Administratif',
        'Financier'
    ];

    if (in_array($user->function, $fullAccess)) {

        // vê tudo
    }

    elseif (in_array($user->function, $readOnly)) {

        // vê tudo mas não edita
    }

    elseif ($user->function === 'Professeur') {

        $query->where('user_id', $user->id);
    }

    elseif ($user->function === 'Parent') {

        $query->whereHas('eleve', function ($q) use ($user) {
            $q->where('parent_id', $user->id);
        });
    }

    elseif ($user->function === 'Eleve') {

        $query->where('eleve_id', $user->eleve_id);
    }

    else {

        return response()->json([]);
    }

    return response()->json(
        $query
            ->orderByDesc('attendance_date')
            ->orderBy('lesson_number')
            ->get()
    );
}


    /**
     * Filtrar matérias pelo nível.
     */
    public function getMatieresByNiveau($niveau)
    {
        $user = Auth::user();

        // Administração vê tudo
        if (in_array($user->function, [
            'Admin',
            'Direction',
            'Se_Pedagogique',
            'Se_Direction',
            'Se_Administratif',
            'Financier'
        ])) {

            return response()->json(
                Matiere::where('level', $niveau)
                    ->orderBy('name')
                    ->get()
            );
        }

        // Professor vê apenas as disciplinas atribuídas
        $matieres = Matiere::where('level', $niveau)
            ->whereIn('id', function ($query) use ($user) {
                $query->select('matiere_id')
                    ->from('user_matiere')
                    ->where('user_id', $user->id);
            })
            ->orderBy('name')
            ->get();

        return response()->json($matieres);
    }


    /**
     * Filtrar turmas pelo nível.
     */
    public function getClassesByNiveau($niveau)
{
    $user = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRAÇÃO
    |--------------------------------------------------------------------------
    */
    if (in_array($user->function, [
        'Admin',
        'Direction',
        'Se_Pedagogique',
        'Se_Direction',
        'Se_Administratif',
        'Financier'
    ])) {

        return response()->json(
            Classe::where('level', $niveau)
                ->orderBy('code')
                ->get()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PARENT
    |--------------------------------------------------------------------------
    */
    if ($user->function === 'Parent') {

        $classes = Classe::where('level', $niveau)
            ->whereHas('inscriptions.eleve', function ($q) use ($user) {

                $q->where('parent_id', $user->id);

            })
            ->orderBy('code')
            ->get();

        return response()->json($classes);
    }

    /*
    |--------------------------------------------------------------------------
    | ELEVE
    |--------------------------------------------------------------------------
    */
    if ($user->function === 'Eleve') {

        $classes = Classe::where('level', $niveau)
            ->whereHas('inscriptions', function ($q) use ($user) {

                $q->where('eleve_id', $user->eleve_id);

            })
            ->orderBy('code')
            ->get();

        return response()->json($classes);
    }

    /*
    |--------------------------------------------------------------------------
    | PROFESSEUR
    |--------------------------------------------------------------------------
    */
    if ($user->function === 'Professeur') {

        $classes = Classe::where('level', $niveau)
            ->whereIn('id', function ($query) use ($user) {

                $query->select('classe_id')
                    ->from('user_matiere')
                    ->where('user_id', $user->id);

            })
            ->orderBy('code')
            ->get();

        return response()->json($classes);
    }

    return response()->json([]);
}


    /**
     * Guardar assiduidade.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDAÇÃO
        |--------------------------------------------------------------------------
        */

       $validated = $request->validate([

            'classe_id' => 'required',

            'matiere_id' => 'required',

            'lesson_number' => 'required',

            'attendance_date' => 'required',

            'attendances' => 'required|array',

            'attendances.*.eleve_id' => 'required',

            'attendances.*.status' => 'required|string',

        ]);


        /*
        |--------------------------------------------------------------------------
        | UTILIZADOR AUTENTICADO
        |--------------------------------------------------------------------------
        |
        | Não recebemos user_id pelo formulário.
        | O ID vem diretamente do utilizador autenticado.
        |
        */

        $userId = Auth::id();

        if (!$userId) {

            return back()
                ->withErrors([
                    'user_id' => 'Utilizador não autenticado.'
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | GUARDAR ASSIDUIDADE
        |--------------------------------------------------------------------------
        */

       foreach ($request->attendances as $attendance) {

            Attendance::updateOrCreate(
                [
                    'eleve_id'        => (int) $attendance['eleve_id'],
                    'attendance_date' => $request->attendance_date,
                    'lesson_number'   => (int) $request->lesson_number,
                    'matiere_id'      => (int) $request->matiere_id,
                ],
                [
                    'classe_id' => (int) $request->classe_id,
                    'user_id'   => (int) $userId,
                    'status'    => (string) $attendance['status'],
                    'remarks'   => $attendance['remarks'] ?? null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECIONAR
        |--------------------------------------------------------------------------
        */
        

        return redirect()
            ->route('attendance.create')
            ->with(
                'success',
                'Assiduidade registada com sucesso!'
            );
    }


/**
 * Mostrar formulário de edição da assiduidade.
 */
public function edit($id)
{
    $attendance = Attendance::with([
        'classe',
        'matiere',
        'user'
    ])->findOrFail($id);

    $user = Auth::user();

    $isAdmin = in_array($user->function, [
        'Admin',
        'Direction',
        'Se_Pedagogique'
    ]);

    if (
        !$isAdmin &&
        $attendance->user_id != $user->id
    ) {
        abort(
            403,
            'Não tem permissão para editar esta assiduidade.'
        );
    }

    $attendanceStudents = Attendance::with('eleve')
        ->where('classe_id', $attendance->classe_id)
        ->whereDate(
            'attendance_date',
            $attendance->attendance_date
        )
        ->where(
            'lesson_number',
            $attendance->lesson_number
        )
        ->where(
            'matiere_id',
            $attendance->matiere_id
        )
        ->orderBy('eleve_id')
        ->get();

    return view(
        'attendance.edit',
        compact(
            'attendance',
            'attendanceStudents'
        )
    );
}


/**
 * Atualizar a assiduidade.
 */
public function update(Request $request, $id)
{
    /*
    |--------------------------------------------------------------------------
    | ENCONTRAR REGISTO
    |--------------------------------------------------------------------------
    */

    $attendance = Attendance::findOrFail($id);


    /*
    |--------------------------------------------------------------------------
    | VERIFICAR PERMISSÕES
    |--------------------------------------------------------------------------
    |
    | admin, se_Pedagogique e direction podem editar qualquer registo.
    |
    | Professor só pode editar registos criados por ele.
    |
    */

    $user = Auth::user();

    $isAdmin = in_array($user->function, [
        'Admin',
        'Se_Pedagogique',
        'Direction'
    ]);

    if (!$isAdmin && $attendance->user_id != $user->id) {

        abort(403, 'Não tem permissão para editar esta assiduidade.');
    }


    /*
    |--------------------------------------------------------------------------
    | VALIDAÇÃO
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate([

        'classe_id' => [
            'required',
            'exists:classes,id'
        ],

        'matiere_id' => [
            'required',
            'exists:matieres,id'
        ],

        'lesson_number' => [
            'required',
            'integer',
            'min:1'
        ],

        'attendance_date' => [
            'required',
            'date'
        ],

        'attendance' => [
            'required',
            'array',
            'min:1'
        ],

        'attendance.*' => [
            'required',
            'in:present,absent,late,justified'
        ],

        'remarks' => [
            'nullable',
            'array'
        ],

        'remarks.*' => [
            'nullable',
            'string',
            'max:255'
        ],
    ]);


    /*
    |--------------------------------------------------------------------------
    | UTILIZADOR AUTENTICADO
    |--------------------------------------------------------------------------
    */

    $userId = Auth::id();

    if (!$userId) {

        return back()
            ->withErrors([
                'user_id' => 'Utilizador não autenticado.'
            ])
            ->withInput();
    }


    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR ASSIDUIDADE
    |--------------------------------------------------------------------------
    */

    foreach ($request->attendance as $eleveId => $status) {

        Attendance::updateOrCreate(

            /*
            |--------------------------------------------------------------------------
            | CRITÉRIOS DO REGISTO
            |--------------------------------------------------------------------------
            */

            [
                'eleve_id'        => $eleveId,
                'attendance_date' => $request->attendance_date,
                'lesson_number'   => $request->lesson_number,
                'matiere_id'      => $request->matiere_id,
            ],

            /*
            |--------------------------------------------------------------------------
            | DADOS A ATUALIZAR
            |--------------------------------------------------------------------------
            */

            [
                'classe_id' => $request->classe_id,

                'user_id' => $userId,

                'status' => $status,

                'remarks' => $request->remarks[$eleveId] ?? null,
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | REDIRECIONAR
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('attendance.listAttendance')
        ->with(
            'success',
            'Assiduidade atualizada com sucesso!'
        );
}


    /**
     * Mostrar página de listagem da assiduidade.
     */
    public function listAttendance()
    {
        $user = Auth::user();

        $classes = collect();

        if ($user->function !== 'Parent') {
            $classes = Classe::orderBy('code')->get();
        }

        return view(
            'attendance.listAttendance',
            compact('classes')
        );
    }


    /**
     * Lista a assiduidade por turma.
     */
 


    /**
     * Lista / filtra a assiduidade.
     */
    public function getAttendance(Request $request)
    {
        $query = Attendance::with([
            'eleve',
            'classe',
            'matiere',
            'user'
        ]);


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR TURMA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('classe_id')) {

            $query->where(
                'classe_id',
                $request->classe_id
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR DATA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('attendance_date')) {

            $query->whereDate(
                'attendance_date',
                $request->attendance_date
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR ESTADO
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | RESULTADO
        |--------------------------------------------------------------------------
        */

        $attendance = $query
            ->orderByDesc('attendance_date')
            ->orderBy('lesson_number')
            ->get();

        return response()->json($attendance);
    }



    // 

    public function getElevesByClasse($classeId)
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRAÇÃO
        |--------------------------------------------------------------------------
        */
        if (in_array($user->function, [
            'Admin',
            'Direction',
            'Se_Pedagogique'
        ])) {

            $eleves = Inscription::with('eleve')
                ->where('classe_id', $classeId)
                ->get()
                ->pluck('eleve')
                ->filter()
                ->values();

            return response()->json($eleves);
        }

        /*
        |--------------------------------------------------------------------------
        | PROFESSOR
        |--------------------------------------------------------------------------
        */
        if ($user->function === 'Professeur') {

            $temAcesso = \App\Models\UserMatiere::where('user_id', $user->id)
                ->where('classe_id', $classeId)
                ->exists();

            if (!$temAcesso) {
                return response()->json([]);
            }

            $eleves = Inscription::with('eleve')
                ->where('classe_id', $classeId)
                ->get()
                ->pluck('eleve')
                ->filter()
                ->values();

            return response()->json($eleves);
        }

        return response()->json([]);
    }


}
