<?php

namespace App\Http\Requests\Profile;

use App\Enums\Goal;
use App\Enums\Level;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'goal' => ['required', Rule::enum(Goal::class)],
            'level' => ['required', Rule::enum(Level::class)],
            'sessions_per_week' => ['required', 'integer', 'between:1,7'],
            'session_duration_minutes' => ['required', 'integer', 'between:15,180'],
            'birth_date' => ['required', 'date', 'before_or_equal:-16 years', 'after:1900-01-01'],
            'weight_kg' => ['required', 'numeric', 'between:30,300'],
            'height_cm' => ['required', 'integer', 'between:100,250'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Ce champ est obligatoire.',
            'integer' => 'Ce champ doit être un nombre entier.',
            'numeric' => 'Ce champ doit être un nombre.',
            'goal.enum' => "Cet objectif n'existe pas.",
            'level.enum' => "Ce niveau n'existe pas.",
            'sessions_per_week.between' => 'Choisissez entre 1 et 7 séances par semaine.',
            'session_duration_minutes.between' => 'Une séance dure entre 15 et 180 minutes.',
            'birth_date.date' => "La date de naissance n'est pas valide.",
            'birth_date.before_or_equal' => 'Vous devez avoir au moins 16 ans.',
            'birth_date.after' => "La date de naissance n'est pas valide.",
            'weight_kg.between' => 'Le poids doit être entre 30 et 300 kg.',
            'height_cm.between' => 'La taille doit être entre 100 et 250 cm.',
        ];
    }
}
