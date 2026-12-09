<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSensitiveZonesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'zones' => ['present', 'array'],
            'zones.*' => ['string', 'distinct', 'exists:body_zones,slug'],
        ];
    }

    public function messages(): array
    {
        return [
            'zones.present' => 'La liste des zones est obligatoire (elle peut être vide).',
            'zones.array' => 'Les zones doivent être une liste.',
            'zones.*.distinct' => 'Cette zone est en double.',
            'zones.*.exists' => "Cette zone n'existe pas.",
        ];
    }
}
