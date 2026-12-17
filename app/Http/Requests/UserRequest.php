<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        /*
        |--------------------------------------------------------------------------
        | Utilizador que está a ser editado
        |--------------------------------------------------------------------------
        */

        $user = $this->route('user');

        /*
        | Se a rota devolver apenas o ID em vez do Model,
        | também funciona.
        */

        $userId = is_object($user)
            ? $user->id
            : $user;


        /*
        |--------------------------------------------------------------------------
        | REGRAS
        |--------------------------------------------------------------------------
        */

        return [

            'firstname' => [
                'required',
                'string',
                'max:255',
            ],

            'lastname' => [
                'nullable',
                'string',
                'max:255',
            ],

            'telephone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'function' => [
                'required',
                'string',
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                /*
                |--------------------------------------------------------------------------
                | IMPORTANTE
                |--------------------------------------------------------------------------
                | Permite que o utilizador mantenha o próprio email
                | quando estiver a editar os seus dados.
                */

                Rule::unique('users', 'email')
                    ->ignore($userId),
            ],

            /*
            |--------------------------------------------------------------------------
            | PASSWORD
            |--------------------------------------------------------------------------
            |
            | Na criação é obrigatória.
            | Na edição pode ficar vazia.
            |
            */

            'password' => [
                $this->isMethod('POST')
                    ? 'required'
                    : 'nullable',

                'string',
                'min:6',
            ],
        ];
    }

    /**
     * Mensagens personalizadas.
     */
    public function messages(): array
    {
        return [

            'firstname.required' =>
                'O campo nome é obrigatório.',

            'firstname.string' =>
                'O nome deve ser um texto válido.',

            'lastname.string' =>
                'O sobrenome deve ser um texto válido.',

            'telephone.string' =>
                'O telefone deve ser um texto válido.',

            'address.string' =>
                'O endereço deve ser um texto válido.',

            'function.required' =>
                'O campo função é obrigatório.',

            'email.required' =>
                'O campo e-mail é obrigatório.',

            'email.email' =>
                'O campo e-mail deve ser um endereço de e-mail válido.',

            'email.unique' =>
                'Este endereço de e-mail já está associado a outro utilizador.',

            'password.required' =>
                'O campo senha é obrigatório.',

            'password.min' =>
                'A senha deve ter pelo menos 6 caracteres.',
        ];
    }

    /**
     * Nomes dos atributos.
     */
    public function attributes(): array
    {
        return [

            'firstname' => 'nome',

            'lastname' => 'sobrenome',

            'telephone' => 'telefone',

            'address' => 'endereço',

            'function' => 'função',

            'email' => 'e-mail',

            'password' => 'senha',
        ];
    }
}