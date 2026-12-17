<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use App\Models\UserMatiere;
use App\Http\Requests\UserMatiereRequest;

class ProfessorController extends Controller
{
    /**
     * Lista todos os utilizadores cuja função é Professeur.
     */
    public function listprofessors()
    {
        $professors = User::where('function', 'Professeur')
            ->orderBy('lastname')
            ->orderBy('firstname')
            ->get();

        return view(
            'professors.listprofessors',
            compact('professors')
        );
    }

    /**
     * Mostrar professor.
     */
    public function show(User $professor)
    {
        return view(
            'professors.show',
            compact('professor')
        );
    }

    /**
     * Exportar professores para CSV.
     */
    public function export()
    {
        $professors = User::where('function', 'Professeur')
            ->orderBy('lastname')
            ->orderBy('firstname')
            ->get();

        $filename = 'professors.csv';

        $handle = fopen($filename, 'w+');

        // BOM para Excel reconhecer UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($handle, [
            'ID',
            'Nom',
            'Prénom',
            'Email',
            'Téléphone',
            'Fonction',
            'Adresse'
        ], ';');

        foreach ($professors as $professor) {

            fputcsv($handle, [
                $professor->id,
                $professor->lastname,
                $professor->firstname,
                $professor->email,
                $professor->telephone,
                $professor->function,
                $professor->address,
            ], ';');
        }

        fclose($handle);

        return response()
            ->download($filename)
            ->deleteFileAfterSend(true);
    }
    
   public function affectprofessor()
    {
        $professors = User::where('function', 'Professeur')
            ->orderBy('lastname')
            ->orderBy('firstname')
            ->get();

        $niveaux = Classe::select('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $classes = Classe::orderBy('code')->get();

        $matieres = Matiere::orderBy('name')->get();

        $annees = AnneeScolaire::orderBy('nome')->get();

        return view(
            'professors.affectprofessor',
            compact(
                'professors',
                'niveaux',
                'classes',
                'matieres',
                'annees'
            )
        );
    }


    /**
 * Registar afetação Professor -> Classe -> Matéria
 */
    public function store(UserMatiereRequest $request)
    {
        $existe = UserMatiere::where('user_id', $request->user_id)
            ->where('classe_id', $request->classe_id)
        ->where('matiere_id', $request->mtiere_id)
            ->where('annee_scolaire_id', $request->annee_scolai_id)
            ->exists();

        if ($existe) {

            return back()->withErrors(['matiere_id' => 'Cette affectation existe déjà.']) ->withInput();
        }

        UserMatiere::create([
            'user_id'            => $request->user_id,
            'classe_id'          => $request->classe_id,
            'matiere_id'         => $request->matiere_id,
            'annee_scolaire_id'  => $request->annee_scolaire_id,
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Affectation enregistrée avec succès.'
            );
    }
}

