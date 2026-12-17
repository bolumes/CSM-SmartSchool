<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'eleve_id',
        'classe_id',
        'matiere_id',
        'user_id',
        'attendance_date',
        'lesson_number',
        'status',
        'remarks',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'lesson_number' => 'integer',
    ];

    /**
     * Aluno
     */
    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    /**
     * Turma
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    /**
     * Disciplina
     */
    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    /**
     * User
     */
    public function user()
    {
    return $this->belongsTo(User::class);
    }

    /**
     * Scope para presenças de uma turma
     */
    public function scopeByClasse($query, $classeId)
    {
        return $query->where('classe_id', $classeId);
    }

    /**
     * Scope para uma data específica
     */
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('attendance_date', $date);
    }

    /**
     * Scope para aluno específico
     */
    public function scopeByEleve($query, $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }
}