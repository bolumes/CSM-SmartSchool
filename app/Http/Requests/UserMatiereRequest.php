<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserMatiereRequest extends FormRequest
{
    /**
     * Autorizar pedido
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'exists:users,id',
            ],

            'classe_id' => [
                'required',
                'exists:classes,id',
            ],

            'matiere_id' => [
                'required',
                'exists:matieres,id',
            ],

            'annee_scolaire_id' => [
                'required',
                'exists:annees_scolaires,id',
            ],
        ];
    }

    /**
     * Mensagens personalizadas
     */
    public function messages(): array
    {
        return [

            'user_id.required' =>
                'Veuillez sélectionner un professeur.',

            'user_id.exists' =>
                'Le professeur sélectionné est invalide.',

            'classe_id.required' =>
                'Veuillez sélectionner une classe.',

            'classe_id.exists' =>
                'La classe sélectionnée est invalide.',

            'matiere_id.required' =>
                'Veuillez sélectionner une matière.',

            'matiere_id.exists' =>
                'La matière sélectionnée est invalide.',

            'annee_scolaire_id.required' =>
                'Veuillez sélectionner une année scolaire.',

            'annee_scolaire_id.exists' =>
                'L’année scolaire sélectionnée est invalide.',
        ];
    }

    /**
     * Nomes amigáveis
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'professeur',
            'classe_id' => 'classe',
            'matiere_id' => 'matière',
            'annee_scolaire_id' => 'année scolaire',
        ];
    }
}