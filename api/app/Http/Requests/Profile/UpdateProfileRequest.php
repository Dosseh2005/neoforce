<?php

namespace App\Http\Requests\Profile;

class UpdateProfileRequest extends StoreProfileRequest
{
    public function rules(): array
    {
        return array_map(
            fn (array $rules) => array_merge(['sometimes'], $rules),
            parent::rules(),
        );
    }
}
