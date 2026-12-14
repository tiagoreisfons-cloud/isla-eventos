<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Por agora, todos. Muda na aula da autorização.
    }

    public function rules(): array
    {
        // Ao editar é o evento da rota; ao criar é null.
        $evento = $this->route('evento');
        $minimo = max(1, $evento?->inscritos ?? 0);

        return [
            'titulo'    => ['required', 'string', 'max:150'],
            'tipo_id'   => ['required', 'exists:tipos,id'],
            'data'      => ['required', 'date', 'after_or_equal:today'],
            'local'     => ['required', 'string', 'max:100'],
            'vagas'     => ['bail', 'required', 'integer', 'min:'.$minimo, 'max:500'],
            'descricao' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        $inscritos = $this->route('evento')?->inscritos ?? 0;

        return [
            'required' => 'O campo :attribute é obrigatório.',
            'max' => 'O campo :attribute não pode ter mais de :max caracteres.',
            'integer' => 'O campo :attribute tem de ser um número inteiro.',
            'data.after_or_equal' => 'A data não pode ser anterior a hoje.',
            'tipo_id.exists' => 'Escolhe um tipo da lista.',
            'date' => 'O campo :attribute tem de ser uma data válida.',
            'vagas.min' => $inscritos > 1
                ? "As vagas não podem ser menos do que os {$inscritos} inscritos."
                : 'Tem de haver pelo menos 1 vaga.',
            'vagas.max' => 'Um evento não pode ter mais de :max vagas.',
        ];
    }

    public function attributes(): array
    {
        return ['titulo' => 'título', 'tipo_id' => 'tipo', 'descricao' => 'descrição'];
    }
}