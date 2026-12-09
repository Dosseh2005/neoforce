<?php

namespace App\Http\Requests\Exercise;

use App\Enums\Level;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexExercisesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'muscle' => ['nullable', 'string', 'exists:muscles,slug'],
            'equipment' => ['nullable', 'string', 'exists:equipment,slug'],
            'difficulty' => ['nullable', Rule::enum(Level::class)],
            'per_page' => ['nullable', 'integer', 'between:1,50'],
        ];
    }

    public function messages(): array
    {
        return [
            'search.max' => 'La recherche est trop longue (100 caractères maximum).',
            'muscle.exists' => "Ce muscle n'existe pas.",
            'equipment.exists' => "Ce matériel n'existe pas.",
            'difficulty.enum' => "Ce niveau de difficulté n'existe pas.",
            'per_page.between' => 'Entre 1 et 50 exercices par page.',
        ];
    }
}
