<?php

namespace App\Actions\Fortify;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array<int, Rule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        return ['required', 'string','confirmed', Password::min(8) //  longueur minimale de 8 caractères
                    ->mixedCase() // au moins une lettre majuscule et une lettre minuscule
                    ->letters() //  au moins une lettre
                    ->numbers() //  au moins un chiffre
                    ->symbols(), //  au moins un symbole
                    ];
    }
}