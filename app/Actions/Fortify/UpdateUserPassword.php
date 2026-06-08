<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;

class UpdateUserPassword implements UpdatesUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and update the user's password.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => $this->passwordRules(),
        ], [
                // Messages d'erreur personnalisés pour les règles de validation
            'current_password.current_password' => __('Le mot de passe actuel est incorrect.'),
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.different' => 'Le nouveau mot de passe doit être différent du mot de passe actuel.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.mixedCase' => 'Le mot de passe doit contenir au moins une lettre majuscule et une lettre minuscule.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
            'password.symbols' => 'Le mot de passe doit contenir au moins un symbole.',
         ])->validateWithBag('updatePassword');

        $user->forceFill([
                // Hash le nouveau mot de passe avant de le sauvegarder dans la base de données
            'password' => Hash::make($input['password']),
                // Génère un nouveau token de "remember me" pour invalider les sessions existantes
            'remember_token' => \Illuminate\Support\Str::random(60),
        ])->save();
    }
}