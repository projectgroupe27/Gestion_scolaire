<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {   
        // Valider les données du formulaire d'inscription
        Validator::make($input, [
            'nom'   => ['required', 'string', 'max:255'],
            'prenom'=> ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->withoutTrashed(), // Assure que l'email est unique même si un utilisateur a été supprimé
            ],

            'role' => ['required', 'string', 'in:admin,personnel,etudiant,enseignant'], // Valide que le rôle 

            'password' => $this->passwordRules(),
    
        ],
            // Messages d'erreur personnalisés pour les règles de validation
            [
                'password.confirmed' => 'Les mots de passe ne correspondent pas.',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
                'password.mixedCase' => 'Le mot de passe doit contenir au moins une lettre majuscule et une lettre minuscule.',
                'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
                'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
                'password.symbols' => 'Le mot de passe doit contenir au moins un symbole.',
            ])->validate();

        return User::create([
            'nom' => $input['nom'],
            'prenom' => $input['prenom'],
            'name' => strtolower($input['prenom']).fake()->numberBetween(100,9999),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role'     => 'etudiant', //  Toujours etudiant, 
        ]);
    }
}