<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment' => ['present', 'array'],
            'equipment.*' => ['string', 'distinct', 'exists:equipment,slug'],
        ];
    }

    public function messages(): array
    {
        return [
            'equipment.present' => 'La liste du matériel est obligatoire (elle peut être vide).',
            'equipment.array' => 'Le matériel doit être une liste.',
            'equipment.*.distinct' => 'Ce matériel est en double.',
            'equipment.*.exists' => "Ce matériel n'existe pas.",
        ];
    }
}
