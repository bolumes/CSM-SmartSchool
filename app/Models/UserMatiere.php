<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserMatiere extends Model
{
    use HasFactory;

    protected $table = 'user_matiere';

    protected $fillable = [
        'user_id',
        'classe_id',
        'matiere_id',
        'annee_scolaire_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }
}