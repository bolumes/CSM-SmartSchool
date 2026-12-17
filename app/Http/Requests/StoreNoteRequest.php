<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    /**
     * Determina se o utilizador está autorizado
     * a efetuar este pedido.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [

            /*
             * ================================
             * DADOS GERAIS
             * ================================
             */

            'niveau' => [
                'required',
                'string',
                'max:50',
            ],

            'classe_id' => [
                'required',
                'integer',
                'exists:classes,id',
            ],

            'matiere_id' => [
                'required',
                'integer',
                'exists:matieres,id',
            ],


            'trimestre' => [
                'required',
                'in:1,2,3',
            ],

            'ano_letivo' => [
                'required',
                'string',
                'max:15',
            ],


            /*
             * ================================
             * NOTAS DOS ALUNOS
             * ================================
             */

            'notas' => [
                'required',
                'array',
                'min:1',
            ],

            /*
             * ID do aluno.
             */
            'notas.*.eleve_id' => [
                'required',
                'integer',
                'exists:eleves,id',
            ],

            /*
             * A nota NÃO é required porque
             * o professor pode deixar alguns
             * alunos sem nota.
             *
             * O controller verifica depois
             * se pelo menos uma nota foi preenchida.
             */
            'notas.*.nota' => [
                'nullable',
                'numeric',
                'min:0',
                'max:20',
            ],

            /*
             * Observação opcional.
             */
            'notas.*.observacao' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    /**
     * Mensagens de validação personalizadas.
     */
    public function messages(): array
    {
        return [

            /*
             * DADOS GERAIS
             */

            'niveau.required' =>
                'O nível é obrigatório.',

            'classe_id.required' =>
                'A classe é obrigatória.',

            'classe_id.exists' =>
                'A classe selecionada não existe.',

            'matiere_id.required' =>
                'A matéria é obrigatória.',

            'matiere_id.exists' =>
                'A matéria selecionada não existe.',

            'professor_id.exists' =>
                'O professor selecionado não existe.',

            'trimestre.required' =>
                'O trimestre é obrigatório.',

            'trimestre.in' =>
                'O trimestre selecionado é inválido.',

            'ano_letivo.required' =>
                'O ano letivo é obrigatório.',


            /*
             * NOTAS
             */

            'notas.required' =>
                'É necessário informar os alunos.',

            'notas.array' =>
                'Os dados das notas são inválidos.',

            'notas.min' =>
                'É necessário informar pelo menos um aluno.',

            'notas.*.eleve_id.required' =>
                'O aluno é obrigatório.',

            'notas.*.eleve_id.exists' =>
                'O aluno selecionado não existe.',

            'notas.*.nota.numeric' =>
                'A nota deve ser um número.',

            'notas.*.nota.min' =>
                'A nota não pode ser inferior a 0.',

            'notas.*.nota.max' =>
                'A nota não pode ser superior a 20.',

            'notas.*.observacao.max' =>
                'A observação não pode ter mais de 1000 caracteres.',
        ];
    }

    /**
     * Nomes amigáveis dos atributos.
     */
    public function attributes(): array
    {
        return [
            'niveau' => 'nível',
            'classe_id' => 'classe',
            'matiere_id' => 'matéria',
            'professor_id' => 'professor',
            'trimestre' => 'trimestre',
            'ano_letivo' => 'ano letivo',
            'notas' => 'notas',
            'notas.*.eleve_id' => 'aluno',
            'notas.*.nota' => 'nota',
            'notas.*.observacao' => 'observação',
        ];
    }
}