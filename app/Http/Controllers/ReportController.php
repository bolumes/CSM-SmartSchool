<?php

namespace App\Http\Controllers;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\AnneeScolaire;
use App\Models\Inscription;
use App\Models\Note;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function dashboard()
    {
        return view('reports.dashboard');
    }

    public function academic()
    {
        $niveaux = Classe::select('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $annees = AnneeScolaire::orderBy('nome')
            ->get();

        return view(
            'reports.academic',
            compact(
                'niveaux',
                'annees'
            )
        );
    }


    public function averageClass(Request $request)
{
    $niveaux = Classe::select('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    $annees = AnneeScolaire::orderBy('nome')->get();

    $query = Classe::with([
        'inscriptions.eleve.notes'
    ]);

    if ($request->filled('niveau')) {
        $query->where('level', $request->niveau);
    }

    if ($request->filled('classe_id')) {
        $query->where('id', $request->classe_id);
    }

    $classes = $query->get();

    $resultados = [];

    foreach ($classes as $classe) {

        $todasNotas = collect();
        $aprovados = 0;

        foreach ($classe->inscriptions as $inscription) {

            if (!$inscription->eleve) {
                continue;
            }

            $notasAluno = $inscription->eleve->notes;

            if ($request->filled('annee_id')) {
                $notasAluno = $notasAluno->where(
                    'annee_scolaire_id',
                    $request->annee_id
                );
            }

            if ($request->filled('trimestre')) {
                $notasAluno = $notasAluno->where(
                    'trimestre',
                    $request->trimestre
                );
            }

            $todasNotas = $todasNotas->merge($notasAluno);

            $mediaAluno = $notasAluno->avg('nota');

            if ($mediaAluno !== null && $mediaAluno >= 10) {
                $aprovados++;
            }
        }

        if ($todasNotas->isEmpty()) {
            continue;
        }

        $resultados[] = (object)[
            'classe' => $classe->code,
            'total_alunos' => $classe->inscriptions->count(),
            'aprovados' => $aprovados,
            'media' => round($todasNotas->avg('nota'), 2),
        ];
    }

    return view(
        'reports.average-class',
        compact(
            'niveaux',
            'annees',
            'resultados'
        )
    );
    }

    public function attendance()
    {
        return view('reports.attendance');
    }

    public function students()
    {
        return view('reports.students');
    }

    public function classes()
    {
        return view('reports.classes');
    }

    public function teachers()
    {
        return view('reports.teachers');
    }


    // Obter filtros por nível
    public function getFiltersByLevel($level)
    {
        $classes = Classe::where(
            'level',
            $level
        )->get();

        $matieres = Matiere::where(
            'level',
            $level
        )->get();

        return response()->json([
            'classes' => $classes,
            'matieres' => $matieres,
        ]);
    }

        // Obter classes por nível

    public function classesByNiveau($level)
    {
        return Classe::where(
            'level',
            $level
        )
        ->orderBy('code')
        ->get();
    }

    // Obter matérias por nível
    public function matieresByNiveau($level)
    {
        return Matiere::where(
            'level',
            $level
        )
        ->orderBy('code')
        ->get();
    }

    // Média por disciplina
    public function averageSubject(Request $request)
    {
        $niveaux = Classe::select('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $annees = AnneeScolaire::orderBy('nome')
            ->get();

        $resultados = [];

        $classes = Classe::with([
            'inscriptions.eleve.notes.matiere'
        ])->get();

        foreach ($classes as $classe) {

            $disciplinas = [];

            foreach ($classe->inscriptions as $inscription) {

                if (!$inscription->eleve) {
                    continue;
                }

                foreach ($inscription->eleve->notes as $note) {

                    if (!$note->matiere) {
                        continue;
                    }

                    $disciplinas[$note->matiere_id][] = $note;
                }
            }

            foreach ($disciplinas as $matiereId => $notes) {

                $notes = collect($notes);

                $aprovados = $notes
                    ->where('nota', '>=', 10)
                    ->count();

                $resultados[] = (object)[

                    'classe' => $classe->code,

                    'disciplina' => $notes
                        ->first()
                        ->matiere
                        ->name,

                    'total_notas' => $notes->count(),

                    'aprovados' => $aprovados,

                    'media' => round(
                        $notes->avg('nota'),
                        2
                    ),
                ];
            }
        }

        return view(
            'reports.average-subject',
            compact(
                'niveaux',
                'annees',
                'resultados'
            )
        );
    }


// Melhores alunos
public function bestStudents(Request $request)
{
    $niveaux = Classe::select('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    $annees = AnneeScolaire::orderBy('nome')
        ->get();

    $query = Note::join('eleves', 'notes.eleve_id', '=', 'eleves.id')
        ->join('inscriptions', 'eleves.id', '=', 'inscriptions.eleve_id')
        ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
        ->selectRaw("
            CONCAT(eleves.nome, ' ', eleves.apelido) as aluno,
            classes.name as classe,
            ROUND(AVG(notes.nota), 2) as media
        ")
        ->groupBy(
            'eleves.id',
            'eleves.nome',
            'eleves.apelido',
            'classes.name'
        );

    // Filtrar por turma
    if ($request->filled('classe_id')) {
        $query->where('classes.id', $request->classe_id);
    }

    // Filtrar por trimestre
    if ($request->filled('trimestre')) {
        $query->where('notes.trimestre', $request->trimestre);
    }

    // Mostrar apenas médias entre 12 e 20
    $query->havingRaw('AVG(notes.nota) >= 12 AND AVG(notes.nota) <= 20');

    $resultados = $query
        ->orderByDesc('media')
        ->get();

    return view(
        'reports.best-students',
        compact(
            'niveaux',
            'annees',
            'resultados'
        )
    );
}

// PDF dos melhores alunos
public function bestStudentsPdf()
{
    $resultados = Note::join('eleves', 'notes.eleve_id', '=', 'eleves.id')
        ->join('inscriptions', 'eleves.id', '=', 'inscriptions.eleve_id')
        ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
        ->selectRaw("
            CONCAT(eleves.nome, ' ', eleves.apelido) as aluno,
            classes.name as classe,
            ROUND(AVG(notes.nota),2) as media
        ")
        ->groupBy(
            'eleves.id',
            'eleves.nome',
            'eleves.apelido',
            'classes.name'
        )
        ->havingRaw('AVG(notes.nota) >= 12')
        ->havingRaw('AVG(notes.nota) <= 20')
        ->orderByDesc('media')
        ->get();

    $pdf = Pdf::loadView(
        'reports.pdf.best-students',
        compact('resultados')
    );

    return $pdf->download('melhores-alunos.pdf');
}

// XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX

// Alunos em risco

public function riskStudents(Request $request)
{
    $niveaux = Classe::select('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    $annees = AnneeScolaire::orderBy('nome')
        ->get();

    $query = Note::join('eleves', 'notes.eleve_id', '=', 'eleves.id')
        ->join('inscriptions', 'eleves.id', '=', 'inscriptions.eleve_id')
        ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
        ->selectRaw("
            CONCAT(eleves.nome, ' ', eleves.apelido) as aluno,
            classes.name as classe,
            ROUND(AVG(notes.nota), 2) as media
        ")
        ->groupBy(
            'eleves.id',
            'eleves.nome',
            'eleves.apelido',
            'classes.name'
        );

    // Filtrar por turma
    if ($request->filled('classe_id')) {
        $query->where('classes.id', $request->classe_id);
    }

    // Filtrar por trimestre
    if ($request->filled('trimestre')) {
        $query->where('notes.trimestre', $request->trimestre);
    }

    // Mostrar apenas médias entre 12 e 20
    $query->havingRaw('AVG(notes.nota) < 12');

    $resultados = $query
        ->orderByDesc('media')
        ->get();

    return view(
        'reports.risk-students',
        compact(
            'niveaux',
            'annees',
            'resultados'
        )
    );
}

// PDF dos alunos em risco
public function riskStudentsPdf()
{
    $resultados = Note::join('eleves', 'notes.eleve_id', '=', 'eleves.id')
        ->join('inscriptions', 'eleves.id', '=', 'inscriptions.eleve_id')
        ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
        ->selectRaw("
            CONCAT(eleves.nome, ' ', eleves.apelido) as aluno,
            classes.name as classe,
            ROUND(AVG(notes.nota),2) as media
        ")
        ->groupBy(
            'eleves.id',
            'eleves.nome',
            'eleves.apelido',
            'classes.name'
        )
        ->havingRaw('AVG(notes.nota) < 12')
        ->orderByDesc('media')
        ->get();

    $pdf = Pdf::loadView(
        'reports.pdf.risk-students',
        compact('resultados')
    );

    return $pdf->download('alunos-em-risco.pdf');
}

// XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX


// XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
// Frequência
public function attendanceIndex()
{
    $niveaux = Classe::select('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    $annees = AnneeScolaire::orderBy('nome')
        ->get();

    return view('reports.assidIndex', compact('niveaux', 'annees')
    );

}

//
public function attendanceSummary()
{
    return view('reports.attendance-summary');
}

// Estatísticas gerais de presença e ausência
public function attendanceAbsentStudents()
{
    $alunos = Attendance::select(
            'eleves.nome',
            'eleves.apelido',
            DB::raw('COUNT(attendances.id) as total_faltas')
        )
        ->join('eleves', 'attendances.eleve_id', '=', 'eleves.id')
        ->where('attendances.status', 'absent')
        ->groupBy(
            'eleves.id',
            'eleves.nome',
            'eleves.apelido'
        )
        ->havingRaw('COUNT(attendances.id) > 2')
        ->orderByDesc('total_faltas')
        ->get();

    return view(
        'reports.attendance-abstudents',
        compact('alunos')
    );
}

// Comparaçao de assiduidade entre as turmas

public function attendanceClass(Request $request)
{
    // Níveis disponíveis
    $niveaux = Classe::select('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    // Turmas disponíveis
    $classes = collect();

    if ($request->filled('niveau')) {
        $classes = Classe::where('level', $request->niveau)
            ->orderBy('code')
            ->get();
    }

    // Anos lectivos disponíveis
    $annees = AnneeScolaire::orderBy('id', 'desc')->get();

    // Consulta principal
    $query = Attendance::query()
        ->join('classes', 'attendances.classe_id', '=', 'classes.id')
        ->select(
            'classes.id',
            'classes.name as turma',
            DB::raw('COUNT(attendances.id) as total_registos'),
            DB::raw("
                SUM(CASE WHEN attendances.status = 'present'
                THEN 1 ELSE 0 END) as total_presencas
            "),
            DB::raw("
                SUM(CASE WHEN attendances.status = 'absent'
                THEN 1 ELSE 0 END) as total_faltas
            ")
        );

    // Filtro por nível
    if ($request->filled('niveau')) {
        $query->where('classes.level', $request->niveau);
    }

    // Filtro por turma
    if ($request->filled('classe_id')) {
        $query->where('attendances.classe_id', $request->classe_id);
    }

    // Filtro por semestre
    if ($request->filled('semestre')) {
        if ($request->semestre == 1) {
            $query->whereMonth('attendances.attendance_date', '<=', 6);
        } elseif ($request->semestre == 2) {
            $query->whereMonth('attendances.attendance_date', '>=', 7);
        }
    }

    // Agrupar resultados
    $turmas = $query
        ->groupBy('classes.id', 'classes.name')
        ->orderBy('classes.name')
        ->get();

    return view(
        'reports.attendanceClasse',
        compact('turmas', 'niveaux', 'classes', 'annees')
    );
}


// Assiduidade por mes
public function attendanceMonthly(Request $request)
{
    // Níveis disponíveis
    $niveaux = Classe::select('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    // Turmas: só aparecem depois de escolher o nível
    $classes = collect();

    if ($request->filled('niveau')) {
        $classes = Classe::where('level', $request->niveau)
            ->orderBy('code')
            ->get();
    }

    // Anos lectivos disponíveis
    $annees = AnneeScolaire::orderBy('id', 'desc')->get();

    // Consulta principal: assiduidade agrupada por mês
    $query = Attendance::query()
        ->join('classes', 'attendances.classe_id', '=', 'classes.id')
        ->select(
            DB::raw('MONTH(attendances.attendance_date) as mes'),
            DB::raw('YEAR(attendances.attendance_date) as ano'),
            DB::raw('COUNT(attendances.id) as total_registos'),
            DB::raw("
                SUM(CASE
                    WHEN attendances.status = 'present'
                    THEN 1 ELSE 0
                END) as total_presencas
            "),
            DB::raw("
                SUM(CASE
                    WHEN attendances.status = 'absent'
                    THEN 1 ELSE 0
                END) as total_faltas
            ")
        );

    // Filtro por nível
    if ($request->filled('niveau')) {
        $query->where('classes.level', $request->niveau);
    }

    // Filtro por turma
    if ($request->filled('classe_id')) {
        $query->where('attendances.classe_id', $request->classe_id);
    }

    // Filtro por semestre
    if ($request->filled('semestre')) {
        if ($request->semestre == 1) {
            $query->whereMonth('attendances.attendance_date', '<=', 6);
        } elseif ($request->semestre == 2) {
            $query->whereMonth('attendances.attendance_date', '>=', 7);
        }
    }

    // Agrupar por mês e ano
    $mensal = $query
        ->groupBy(
            DB::raw('YEAR(attendances.attendance_date)'),
            DB::raw('MONTH(attendances.attendance_date)')
        )
        ->orderBy('ano')
        ->orderBy('mes')
        ->get();

    return view(
        'reports.attendanceMonthly',
        compact('mensal', 'niveaux', 'classes', 'annees')
    );
}

//

public function exportarPdf(Request $request)
{
    // Consulta principal: igual à página de comparação
    $query = Attendance::query()
        ->join('classes', 'attendances.classe_id', '=', 'classes.id')
        ->select(
            'classes.id',
            'classes.name as turma',
            DB::raw('COUNT(attendances.id) as total_registos'),
            DB::raw("
                SUM(CASE
                    WHEN attendances.status = 'present'
                    THEN 1 ELSE 0
                END) as total_presencas
            "),
            DB::raw("
                SUM(CASE
                    WHEN attendances.status = 'absent'
                    THEN 1 ELSE 0
                END) as total_faltas
            ")
        );

    // Filtro por nível
    if ($request->filled('niveau')) {
        $query->where('classes.level', $request->niveau);
    }

    // Filtro por turma
    if ($request->filled('classe_id')) {
        $query->where('attendances.classe_id', $request->classe_id);
    }

    // Filtro por semestre
    if ($request->filled('semestre')) {
        if ($request->semestre == 1) {
            $query->whereMonth('attendances.attendance_date', '<=', 6);
        } elseif ($request->semestre == 2) {
            $query->whereMonth('attendances.attendance_date', '>=', 7);
        }
    }

    // Obter resultados
    $turmas = $query
        ->groupBy('classes.id', 'classes.name')
        ->orderBy('classes.name')
        ->get();

    // Calcular totais gerais
    $totalRegistos = $turmas->sum('total_registos');
    $totalPresencas = $turmas->sum('total_presencas');
    $totalFaltas = $turmas->sum('total_faltas');

    $taxaAssiduidade = $totalRegistos > 0
        ? ($totalPresencas / $totalRegistos) * 100
        : 0;

    // Gerar PDF
    $pdf = Pdf::loadView('reports.pdf.comparaAssidui', compact(
        'turmas',
        'totalRegistos',
        'totalPresencas',
        'totalFaltas',
        'taxaAssiduidade'
    ))
    ->setPaper('a4', 'landscape');

    return $pdf->download(
        'comparacao-assiduidade-' . now()->format('Y-m-d') . '.pdf'
    );

}

// Media por turma
public function academicAverageClassPdf(Request $request)
{
    $query = Classe::with([
        'inscriptions.eleve.notes'
    ]);

    if ($request->filled('niveau')) {
        $query->where('level', $request->niveau);
    }

    if ($request->filled('classe_id')) {
        $query->where('id', $request->classe_id);
    }

    $classes = $query->get();

    $resultados = [];

    foreach ($classes as $classe) {

        $todasNotas = collect();

        $aprovados = 0;

        foreach ($classe->inscriptions as $inscription) {

            if (!$inscription->eleve) {
                continue;
            }

            $notasAluno = $inscription->eleve->notes;

            if ($request->filled('annee_id')) {
                $notasAluno = $notasAluno->where(
                    'annee_scolaire_id',
                    $request->annee_id
                );
            }

            if ($request->filled('trimestre')) {
                $notasAluno = $notasAluno->where(
                    'trimestre',
                    $request->trimestre
                );
            }

            $todasNotas = $todasNotas->merge($notasAluno);

            $mediaAluno = $notasAluno->avg('nota');

            if ($mediaAluno !== null && $mediaAluno >= 10) {
                $aprovados++;
            }
        }

        if ($todasNotas->isEmpty()) {
            continue;
        }

        $resultados[] = (object)[
            'classe'        => $classe->code,
            'total_alunos'  => $classe->inscriptions->count(),
            'aprovados'     => $aprovados,
            'media'         => round($todasNotas->avg('nota'), 2),
        ];
    }

    $pdf = Pdf::loadView(
        'reports.pdf.mediaPorTurma',
        compact('resultados')
    )->setPaper('a4', 'landscape');

    return $pdf->download('media-por-turma.pdf');
}


//

public function averageSubjectPdf(Request $request)
{
    $query = DB::table('notes')
        ->join('eleves', 'notes.eleve_id', '=', 'eleves.id')
        ->join('inscriptions', 'eleves.id', '=', 'inscriptions.eleve_id')
        ->join('classes', 'inscriptions.classe_id', '=', 'classes.id')
        ->join('matieres', 'notes.matiere_id', '=', 'matieres.id')
        ->select(
            'classes.name as classe',
            'matieres.name as disciplina',
            DB::raw('AVG(notes.nota) as media'),
            DB::raw('COUNT(notes.id) as total_notas'),
            DB::raw('SUM(CASE WHEN notes.nota >= 10 THEN 1 ELSE 0 END) as aprovados')
        );

    // Turma
    if ($request->filled('classe_id')) {
        $query->where('classes.id', $request->classe_id);
    }

    // Disciplina
    if ($request->filled('matiere_id')) {
        $query->where('matieres.id', $request->matiere_id);
    }

    // Trimestre
    if ($request->filled('trimestre')) {
        $query->where('notes.trimestre', $request->trimestre);
    }

    // Ano lectivo
    if ($request->filled('annee_id')) {
        $query->where('notes.annee_id', $request->annee_id);
    }

    $resultados = $query
        ->groupBy(
            'classes.name',
            'matieres.name'
        )
        ->orderBy('classes.name')
        ->orderBy('matieres.name')
        ->get();

    $pdf = Pdf::loadView(
        'reports.pdf.average-subject',
        compact('resultados')
    );

    $pdf->setPaper('A4', 'landscape');

    return $pdf->stream('media-por-disciplina.pdf');
}


// Boletins
public function reportCards(Request $request)
{
    return view('reports.report-cards');
}



}
