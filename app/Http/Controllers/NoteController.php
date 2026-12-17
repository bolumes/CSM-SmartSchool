<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\UserMatiere;
use App\Models\Note;
use App\Models\Professor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class NoteController extends Controller
{
    /**
     * =========================================================
     * CONFIRMAÇÃO DE ACESSO ÀS NOTAS
     * =========================================================
     */

    /**
     * Mostrar página de confirmação de acesso às notas.
     */
    public function showConfirmAccess()
    {
        return view('notes.confirm-access');
    }

    /**
     * Verificar palavra-passe do utilizador autenticado.
     */
    public function verifyAccess(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'string'
            ],
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withInput()
                ->with('error', 'Palavra-passe incorreta.');
        }

        session([
            'notes_access' => true,
        ]);

        return redirect()->route('notes.create');
    }


    /**
     * =========================================================
     * CRIAR NOTAS
     * =========================================================
     */

    /**
     * Mostrar formulário de criação de notas.
     */
    public function create()
    {
        $user = Auth::user();

        $professors = Professor::orderBy('firstname')
            ->orderBy('lastname')
            ->get();

        // Admin e Se_Administratif podem ver todas as classes e matérias
        if (
            $user->function === 'Admin' ||
            $user->function === 'Se_Administratif'
        ) {

            $classes = Classe::orderBy('code')->get();

            $matieres = Matiere::orderBy('name')->get();
        }

        // Professor
        else {

            $affectations = UserMatiere::with([
                'classe',
                'matiere'
            ])
            ->where('user_id', $user->id)
            ->get();

            $classes = $affectations
                ->pluck('classe')
                ->filter()
                ->unique('id')
                ->values();

            $matieres = $affectations
                ->pluck('matiere')
                ->unique('id')
                ->values();
        }

        return view('notes.create',compact('classes','professors','matieres'));
    }


    /**
     * Guardar notas dos alunos.
     */
    public function store(StoreNoteRequest $request)
    {
        $validated = $request->validated();

        $user = Auth::user();

        if (
            !in_array($user->function, ['Admin', 'Se_Administratif'])
            &&
            !$this->canManageNote(
                $user,
                $validated['classe_id'],
                $validated['matiere_id']
            )
        ) {

            abort(
                403,
                'Você não está autorizado a lançar notas para esta turma e matéria.'
            );
        }

        $notas = collect(
            $validated['notas'] ?? []
        );

        /*
         * =====================================================
         * APENAS NOTAS PREENCHIDAS
         * =====================================================
         */

        $notasPreenchidas = $notas->filter(function ($nota) {

            return isset($nota['nota'])
                && $nota['nota'] !== null
                && $nota['nota'] !== '';
        });

        /*
         * Não permitir guardar sem nenhuma nota.
         */

        if ($notasPreenchidas->isEmpty()) {

            return back()
                ->withInput()
                ->withErrors([
                    'notas' =>
                        'Pelo menos uma nota deve ser preenchida.'
                ]);
        }


        /*
         * =====================================================
         * VERIFICAR MATÉRIA
         * =====================================================
         */

        $matiere = Matiere::find(
            $validated['matiere_id']
        );

        if (!$matiere) {

            return back()
                ->withInput()
                ->withErrors([
                    'matiere_id' =>
                        'A matéria selecionada não existe.'
                ]);
        }

        /*
         * =====================================================
         * OBTER IDs DOS ALUNOS
         * =====================================================
         */

        $elevesIds = $notasPreenchidas
            ->pluck('eleve_id')
            ->filter()
            ->unique()
            ->values();


        if ($elevesIds->isEmpty()) {

            return back()
                ->withInput()
                ->withErrors([
                    'notas' =>
                        'Nenhum aluno válido foi selecionado.'
                ]);
        }


        /*
         * =====================================================
         * VERIFICAR ALUNOS
         * =====================================================
         *
         * O aluno precisa pertencer à classe selecionada.
         */

        $eleves = Eleve::whereIn(
            'id',
            $elevesIds
        )
        ->whereHas(
            'inscriptions',
            function ($query) use ($validated) {

                $query->where(
                    'classe_id',
                    $validated['classe_id']
                );
            }
        )
        ->get();


        if ($eleves->count()!== $elevesIds->count()){

            return back()
                ->withInput()
                ->withErrors([
                    'notas' =>
                        'Um ou mais alunos não pertencem à classe selecionada.'
                ]);
        }


        /*
         * =====================================================
         * GUARDAR NOTAS
         * =====================================================
         */

        DB::transaction(function () use (
            $notasPreenchidas,
            $validated
        ) {

            foreach (
                $notasPreenchidas
                as $notaData
            ) {

                Note::create([

                    'eleve_id' =>
                        $notaData['eleve_id'],

                    'matiere_id' =>
                        $validated['matiere_id'],

                    'user_id' =>
                        auth()->id(),

                    'nota' =>
                        $notaData['nota'],

                    'trimestre' =>
                        $validated['trimestre'],

                    'ano_letivo' =>
                        $validated['ano_letivo'],

                    'observation' =>
                        $notaData['observacao']
                        ?? null,
                ]);
            }
        });


        /*
         * =====================================================
         * MENSAGEM DE SUCESSO
         * =====================================================
         */

        $quantidade =
            $notasPreenchidas->count();


        return redirect()
            ->route('notes.create')
            ->with(
                'success',
                $quantidade === 1
                    ? 'Nota guardada com sucesso!'
                    : "{$quantidade} notas guardadas com sucesso!"
            );
    }


    /**
     * =========================================================
     * AJAX - MATÉRIAS POR NÍVEL
     * =========================================================
     */

    public function getMatieresByNiveau($niveau)
    {
        $matieres = Matiere::where(
            'level',
            $niveau
        )
        ->orderBy('name')
        ->get();

        return response()->json(
            $matieres
        );
    }


    /**
     * =========================================================
     * AJAX - ALUNOS POR CLASSE
     * =========================================================
     *
     * Parent:
     *
     * só recebe os seus próprios filhos.
     */

   public function getElevesByClasse($classeId)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'Não autenticado.'
            ], 401);
        }

        $query = Eleve::with([
            'inscriptions.classe'
        ])
        ->whereHas('inscriptions', function ($query) use ($classeId) {
            $query->where('classe_id', $classeId);
        });

        /*
        * Parent: apenas os próprios filhos
        */
        if ($user->function === 'Parent') {

            $query->where(
                'parent_id',
                $user->id
            );
        }

        /*
        * Eleve: apenas o próprio registo
        */
        elseif ($user->function === 'Eleve') {

            $query->where(
                'user_id',
                $user->id
            );
        }

        $eleves = $query
            ->orderBy('nome')
            ->orderBy('apelido')
            ->get()
            ->map(function ($eleve) use ($classeId) {

                $inscription = $eleve->inscriptions
                    ->where('classe_id', $classeId)
                    ->first();

                return [
                    'id' => $eleve->id,
                    'matricula' => $eleve->matricula,
                    'nome' => $eleve->nome,
                    'apelido' => $eleve->apelido,

                    'classe' => [
                        'id' => $inscription?->classe?->id,
                        'code' => $inscription?->classe?->code,
                    ],
                ];
            });

        return response()->json($eleves);
    }

    /**
     * =========================================================
     * LISTA DE NOTAS
     * =========================================================
     */

    public function listenotes(Request $request){
    $classeId = $request->input('classe_id');

    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN / SE_ADMINISTRATIF / SE_DIRECTION
    |--------------------------------------------------------------------------
    */
    if (
        in_array(
            $user->function,
            [
                'Admin',
                'Se_Administratif',
                'Se_Direction'
            ]
        )
    ) {

        $classes = Classe::orderBy('code')->get();

        $matieres = Matiere::orderBy('name')->get();

        $elevesQuery = Eleve::query();

        if ($classeId) {

            $elevesQuery->whereHas(
                'inscriptions',
                function ($query) use ($classeId) {

                    $query->where(
                        'classe_id',
                        $classeId
                    );
                }
            );
        }

        $eleves = $elevesQuery
            ->with([
                'notes.matiere',
                'inscriptions.classe'
            ])
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | PROFESSEUR
    |--------------------------------------------------------------------------
    */
    elseif ($user->function === 'Professeur') {

        $classes = UserMatiere::with('classe')
            ->where('user_id', $user->id)
            ->get()
            ->pluck('classe')
            ->filter()
            ->unique('id')
            ->sortBy('code')
            ->values();

        $matiereIds = UserMatiere::where(
            'user_id',
            $user->id
        )
        ->pluck('matiere_id')
        ->unique();

        $matieres = Matiere::whereIn(
            'id',
            $matiereIds
        )
        ->orderBy('name')
        ->get();

        $elevesQuery = Eleve::query();

        if ($classeId) {

            $autorise = UserMatiere::where(
                'user_id',
                $user->id
            )
            ->where(
                'classe_id',
                $classeId
            )
            ->exists();

            if (!$autorise) {

                abort(
                    403,
                    'Você não está autorizado a consultar esta turma.'
                );
            }

            $elevesQuery->whereHas(
                'inscriptions',
                function ($query) use ($classeId) {

                    $query->where(
                        'classe_id',
                        $classeId
                    );
                }
            );
        }

        $eleves = $elevesQuery
            ->with([
                'notes.matiere',
                'inscriptions.classe'
            ])
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | PARENT
    |--------------------------------------------------------------------------
    */
    elseif ($user->function === 'Parent') {

        $elevesQuery = Eleve::where(
            'parent_id',
            $user->id
        )
        ->with([
            'notes.matiere',
            'inscriptions.classe'
        ]);

        if ($classeId) {

            $elevesQuery->whereHas(
                'inscriptions',
                function ($query) use ($classeId) {

                    $query->where(
                        'classe_id',
                        $classeId
                    );
                }
            );
        }

        $eleves = $elevesQuery->get();

        $classes = Classe::whereIn(
            'id',
            Eleve::where(
                'parent_id',
                $user->id
            )
            ->with('inscriptions')
            ->get()
            ->flatMap(function ($eleve) {

                return $eleve
                    ->inscriptions
                    ->pluck('classe_id');
            })
            ->unique()
        )->get();

        $matieres = Matiere::orderBy('name')->get();
    }

    /*
    |--------------------------------------------------------------------------
    | ELEVE
    |--------------------------------------------------------------------------
    */
    elseif ($user->function === 'Eleve') {

        $eleveAuth = Eleve::where(
            'user_id',
            $user->id
        )->first();

        if (!$eleveAuth) {

            $classes = collect();
            $matieres = collect();
            $eleves = collect();

        } else {

            $elevesQuery = Eleve::where(
                'id',
                $eleveAuth->id
            );

            if ($classeId) {

                $elevesQuery->whereHas(
                    'inscriptions',
                    function ($query) use ($classeId) {

                        $query->where(
                            'classe_id',
                            $classeId
                        );
                    }
                );
            }

            $eleves = $elevesQuery
                ->with([
                    'notes.matiere',
                    'inscriptions.classe'
                ])
                ->get();

            $classes = Classe::whereIn(
                'id',
                $eleveAuth
                    ->inscriptions()
                    ->pluck('classe_id')
            )->get();

            $matieres = Matiere::orderBy('name')->get();
        }
    }

    else {

        $classes = collect();
        $matieres = collect();
        $eleves = collect();
    }

    /*
    |--------------------------------------------------------------------------
    | ORGANIZAR DADOS
    |--------------------------------------------------------------------------
    */
    $data = [];

    foreach ($eleves as $eleve) {

        if ($user->function === 'Professeur') {

            $matiereIds = UserMatiere::where(
                'user_id',
                $user->id
            )->pluck('matiere_id');

            $notes = $eleve->notes
                ->whereIn(
                    'matiere_id',
                    $matiereIds
                )
                ->groupBy(
                    'matiere_id'
                );

        } else {

            $notes = $eleve->notes
                ->groupBy(
                    'matiere_id'
                );
        }

        $data[$eleve->id] = [

            'eleve' => $eleve,

            'notes' => $notes,
        ];
    }

    return view(
        'notes.listenotes',
        compact(
            'classes',
            'matieres',
            'data'
        )
    );
}

    /**
     * =========================================================
     * CONSULTAR / EDITAR NOTAS DE UM ALUNO
     * =========================================================
     */

    public function editByEleve($id)
    {
        $user = Auth::user();


        /*
         * =====================================================
         * VERIFICAR LOGIN
         * =====================================================
         */

        if (!$user) {

            return redirect()->route('login');
        }


        /*
         * =====================================================
         * OBTER ALUNO
         * =====================================================
         */

        $eleve = Eleve::with([
            'notes.matiere', 
            'inscriptions.classe'
        ])->findOrFail($id);



        /*
        |--------------------------------------------------------------------------
        | PROFESSOR
        |--------------------------------------------------------------------------
        |
        | O professor só pode consultar ou editar
        | notas das matérias que lhe foram atribuídas
        | para a turma do aluno.
        |
        */

        if ($user->function === 'Professeur') {

            $classeId = $eleve->inscriptions()
                ->latest('id')
                ->value('classe_id');

            $editableMatieres = UserMatiere::where('user_id', $user->id)
                ->where('classe_id', $classeId)
                ->pluck('matiere_id')
                ->toArray();

            if (empty($editableMatieres)) {

                abort(
                    403,
                    'Vous n’avez aucune matière attribuée pour cette classe.'
                );

            }
        }

        


        /*
         * =====================================================
         * PARENT
         * =====================================================
         *
         * Só pode consultar o próprio filho.
         */

        if ($user->function === 'Parent' && (int) $eleve->parent_id !== (int) $user->id) 
        {

            abort(
                403,
                'Não tem autorização para consultar as notas deste aluno.'
            );
        }


        /*
         * =====================================================
         * ALUNO
         * =====================================================
         *
         * Só pode consultar os próprios dados.
         */

        if ($user->function === 'Eleve'  && $eleve->user_id  && (int) $eleve->user_id !==  (int) $user->id) {

            abort(
                403,
                'Não tem autorização para consultar as notas deste aluno.'
            );
        }


        /*
         * =====================================================
         * ORGANIZAR NOTAS
         * =====================================================
         */

        $notesByTrimestre = $eleve->notes ->groupBy('trimestre');

       
        $editableMatieres = [];

        if ($user->function === 'Professeur') {

            $classeId = $eleve->inscriptions
                ->first()?->classe_id;

            $editableMatieres = UserMatiere::where(
                    'user_id',
                    $user->id
                )
                ->where(
                    'classe_id',
                    $classeId
                )
                ->pluck('matiere_id')
                ->toArray();
        }

        $classeId = $eleve->inscriptions()
        ->latest()
        ->value('classe_id');
       
        return view('notes.edit',compact('eleve','notesByTrimestre','editableMatieres'));

    }


    /**
     * =========================================================
     * ATUALIZAR NOTAS
     * =========================================================
     */

    public function updateByEleve(Request $request, $id){
    $user = Auth::user();
    

    /*
     * =====================================================
     * VERIFICAR LOGIN
     * =====================================================
     */
    if (!$user) {
        return redirect()->route('login');
    }

    /*
     * =====================================================
     * PARENT NÃO PODE ALTERAR
     * =====================================================
     */
    if ($user->function === 'Parent') {

        abort(
            403,
            'Os encarregados de educação não podem alterar notas.'
        );
    }

    /*
     * =====================================================
     * OBTER ALUNO
     * =====================================================
     */
    $eleve = Eleve::with([
        'notes',
        'inscriptions'
    ])->findOrFail($id);

    /*
     * =====================================================
     * ALUNO NÃO PODE ALTERAR
     * =====================================================
     */
    if (
        $user->function === 'Eleve'
        &&
        $eleve->user_id
        &&
        (int) $eleve->user_id !== (int) $user->id
    ) {

        abort(
            403,
            'Não tem autorização para alterar as notas deste aluno.'
        );
    }

    /*
     * =====================================================
     * VALIDAR
     * =====================================================
     */
    $validated = $request->validate([
        'notes' => [
            'required',
            'array'
        ],

        'notes.*' => [
            'nullable',
            'numeric',
            'min:0',
            'max:20'
        ],
    ]);

    /*
     * =====================================================
     * OBTER CLASSE DO ALUNO
     * =====================================================
     */
    $classeId = $eleve->inscriptions()
        ->latest('id')
        ->value('classe_id');

    /*
     * =====================================================
     * ATUALIZAR NOTAS
     * =====================================================
     */
    DB::transaction(function () use (
        $validated,
        $eleve,
        $user,
        $classeId
    ) {

        foreach ($validated['notes'] as $noteId => $value) {

            $note = Note::where(
                    'id',
                    $noteId
                )
                ->where(
                    'eleve_id',
                    $eleve->id
                )
                ->first();

            if (!$note) {
                continue;
            }

            /*
             * Ignorar valores vazios
             */
            if (
                $value === null
                ||
                $value === ''
            ) {
                continue;
            }

            /*
             * =============================================
             * PROFESSOR
             * Apenas matérias atribuídas
             * =============================================
             */
            if ($user->function === 'Professeur') {

                $allowed = UserMatiere::where(
                        'user_id',
                        $user->id
                    )
                    ->where(
                        'classe_id',
                        $classeId
                    )
                    ->where(
                        'matiere_id',
                        $note->matiere_id
                    )
                    ->exists();

                /*
                 * Se não pertence ao professor,
                 * simplesmente ignora.
                 */
                if (!$allowed) {
                    continue;
                }
            }

            /*
             * =============================================
             * ATUALIZAR NOTA
             * =============================================
             */
            $note->update([
                'nota' => $value
            ]);
        }
    });

    /*
     * =====================================================
     * RETORNO
     * =====================================================
     */
    return redirect()
        ->route(
            'notes.notesEleves',
            [
                'id' => $eleve->id
            ]
        )
        ->with(
            'success',
            'Notas atualizadas com sucesso!'
        );
}

    // Admin e Se_Administratif podem gerir todas as notas, enquanto os professores só podem gerir as notas das matérias que lhes foram atribuídas para uma determinada classe.
    private function canManageNote( $user, $classeId, $matiereId){
    if (
        in_array(
            $user->function,
            [
                'Admin',
                'Se_Administratif'
            ]
        )
    ) {
        return true;
    }

    return UserMatiere::where(
            'user_id',
            $user->id
        )
        ->where(
            'classe_id',
            $classeId
        )
        ->where(
            'matiere_id',
            $matiereId
        )
        ->exists();
}


    // =========================================================
    // AJAX - MATÉRIAS POR CLASSE
    public function getMatieresByClasse($classeId)
    {
        $user = Auth::user();

        if (
            in_array(
                $user->function,
                ['Admin', 'Se_Administratif']
            )
        ) {

            return response()->json(
                Matiere::orderBy('name')->get()
            );
        }

        $matieres = UserMatiere::with('matiere')
            ->where('user_id', $user->id)
            ->where('classe_id', $classeId)
            ->get()
            ->pluck('matiere')
            ->filter()
            ->unique('id')
            ->values();

        return response()->json($matieres);
    }



     /**
     * Exportar Bulletin de Notes para CSV.
     */
    public function exportBulletin($eleveId)
    {
        $eleve = Eleve::with([
            'notes.matiere',
            'inscriptions.classe'
        ])->findOrFail($eleveId);

        $filename = 'bulletin_'.$eleve->matricula.'.csv';

        $handle = fopen($filename, 'w+');

        // UTF-8 para Excel
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($handle, [
            'BULLETIN DE NOTES'
        ], ';');

        fputcsv($handle, [], ';');

        fputcsv($handle, [
            'Matricule',
            $eleve->matricula
        ], ';');

        fputcsv($handle, [
            'Nom',
            $eleve->nome.' '.$eleve->apelido
        ], ';');

        fputcsv($handle, [
            'Classe',
            $eleve->inscriptions->first()?->classe?->code ?? '-'
        ], ';');

        fputcsv($handle, [], ';');

        fputcsv($handle, [
            'Trimestre',
            'Matière',
            'Note',
            'Observation'
        ], ';');

        foreach ($eleve->notes as $note) {

            fputcsv($handle, [

                $note->trimestre,

                $note->matiere->name ?? '',

                $note->nota,

                $note->nota >= 10
                    ? 'Validé'
                    : 'Échec'

            ], ';');
        }

        fclose($handle);

        return response()
            ->download($filename)
            ->deleteFileAfterSend(true);
    }


    public function exportBulletinPdf($eleveId)
{
    $eleve = Eleve::with([
        'notes.matiere',
        'inscriptions.classe'
    ])->findOrFail($eleveId);

    $notes = $eleve->notes
        ->sortBy([
            ['trimestre', 'asc'],
            ['matiere_id', 'asc']
        ]);

    $trimestres = $notes
        ->groupBy('trimestre')
        ->map(function ($notesTrimestre) {

            return $notesTrimestre
                ->groupBy('matiere_id')
                ->map(function ($matiereNotes) {

                    return [
                        'matiere' => $matiereNotes->first()->matiere,
                        'notes'    => $matiereNotes,
                        'moyenne'  => round(
                            $matiereNotes->avg('nota'),
                            2
                        ),
                    ];
                });
        });

    $pdf = Pdf::loadView(
        'notes.bulletin',
        [
            'eleve'      => $eleve,
            'notes'      => $notes,
            'trimestres' => $trimestres,
        ]
    );

    $pdf->setPaper('A4', 'portrait');

    return $pdf->stream(
        'Bulletin_' . $eleve->matricula . '.pdf'
    );
}

public function exportarMeuBoletim()
{
    // Confirmar que existe uma sessão de aluno válida
    $eleveId = session('eleve_id');

    if (
        session('eleve_authenticated') !== true ||
        !$eleveId
    ) {
        return redirect()->route('aluno.login');
    }

    // Obter exclusivamente o aluno autenticado
    $eleve = Eleve::with([
        'notes.matiere',
        'inscriptions.classe'
    ])->findOrFail($eleveId);

    // Reutilizar a geração PDF existente
    return app(NoteController::class)
        ->exportBulletinPdf($eleve->id);
}


}
