<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable implements MustVerifyEmail
{
   
    use HasFactory, Notifiable;

    // 
    protected $fillable = [
        'nom',
        'prenom',
        'name',
        'email',
        'password',
        'role',
        'suspended_at',
    ];
    
    // Champs masqués
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',

    ];

    // Conversions de type automatiques
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted',
            'two_factorconfirmed_at' => 'datetime',
            'password' => 'hashed',
            'suspended_at'      => 'datetime',
        ];
    }

    // Les méthodes 
    // Vérifie si l'utilisateur est un administrateur
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Vérifie si l'utilisateur est un étudiant
    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    
    // Verifier si l'utilisateur est enseignant
    
    public function isEnseignant(): bool
    {
        return $this->role === 'enseignant';
    }

    // Verifier si l'utilisateur est un personnel
    
    public function isPersonnel(): bool
    {
        return $this->role === 'personnel';
    }
    

    public function etudiant()
    {
        return $this->hasOne(Etudiant::class);
    }

    public function enseignant()
    {
        return $this->hasOne(Enseignant::class);
    }

    public function personnel()
    {
        return $this->hasOne(Personnel::class);
    }
    // Obtenir le libelle du role en francais
    //Utilisation : $user->roleLabel  (accesseur automatique)
    
    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin'      => 'Administrateur',
            'enseignant' => 'Enseignant',
            'etudiant'   => 'Etudiant',
            'personnel'  => 'Personnel',
            default      => 'Inconnu',
        };
    }


}