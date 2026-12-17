<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $table = 'notes';

    protected $fillable = [
        'eleve_id',
        'matiere_id',
        'user_id',
        'nota',
        'trimestre',
        'ano_letivo',
        'observacao',
    ];

    /**
     * Relacionamento com a tabela eleves (aluno)
     */
    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    /**
     * Relacionamento com a tabela matieres (disciplina)
     */
    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'matiere_id');
    }

    /**
     * Relacionamento com a tabela users (usuário que lançou a nota)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    
}