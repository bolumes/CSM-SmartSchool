<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgeventRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sala_id' => 'required|exists:salas,id',
            'event_id' => 'required|exists:events,id',
            'date' => 'required|date',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i|after:start',
            'day_of_week' => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'sala_id.required' => 'A sala é obrigatória.',
            'event_id.required' => 'O evento é obrigatório.',
            'date.required' => 'A data é obrigatória.',

            'start.required' => 'A hora de início é obrigatória.',
            'start.date_format' => 'A hora de início deve estar no formato HH:mm.',

            'end.required' => 'A hora de término é obrigatória.',
            'end.date_format' => 'A hora de término deve estar no formato HH:mm.',
            'end.after' => 'A hora de término deve ser posterior à hora de início.',

            'day_of_week.required' => 'O dia da semana é obrigatório.',
        ];
    }   
}
