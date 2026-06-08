<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Enseignant extends Model
{
    use HasFactory;

    //  CHAMPS ASSIGNABLES EN MASSE 
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'sexe',
        'telephone',
        'photo',
        'user_id',
        'grade_enseignant',
        'departement_id',
    ];

    protected $casts = [
        'sexe' => 'string',
    ];

    
    const GRADES = [
        'Assistant'  => 'Assistant',
        'Docteur'    => 'Docteur',
        'Professeur' => 'Professeur',
    ];

    // RELATIONS 
    // Un enseignant appartient à un compte utilisateur.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un enseignant appartient à un département.
    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function matieres()
    {
        return $this->hasMany(Matiere::class, 'enseignant_id');
    }
    // Les étudiants de cet enseignant via ses cours.
    public function etudiants()
    {
        return $this->hasManyThrough(
            Etudiant::class,     // Modèle cible
            Matiere::class,        // Modèle intermédiaire
            'enseignant_id',     // FK sur la table cours
            'id',                // FK sur la table etudiants
            'id',                // Clé locale (enseignants.id)
            'etudiant_id'        // Clé sur la table cours (adaptez si besoin)
        );
    }



    // SCOPES 
    
    // Filtrer par département.
    public function scopeDuDepartement(Builder $query, int $departementId): Builder
    {
        return $query->where('departement_id', $departementId);
    }



    // Filtrer par grade.
    public function scopeDuGrade(Builder $query, string $grade): Builder
    {
        return $query->where('grade_enseignant', $grade);
    }

    // Enseignants ayant un compte utilisateur.
    public function scopeAvecCompte(Builder $query): Builder
    {
        return $query->whereNotNull('user_id');
    }


    // Recherche sur nom, prénom, email, spécialité.
    public function scopeRecherche(Builder $query, string $terme): Builder
    {
        return $query->where(function ($q) use ($terme) {
            $q->where('nom',        'like', "%{$terme}%")
              ->orWhere('prenom',    'like', "%{$terme}%")
              ->orWhere('email',     'like', "%{$terme}%");
        });
    }

    // recuperer le grade
    public function getGradeAttribute($value)
    {
        return $value;
    }
    //  ACCESSORS 
    // Nom complet formaté : "Pr. MENSAH Koffi"
    public function getNomCompletAttribute(): string
    {
        $prefixe = match($this->grade_enseignant) {
            'Professeur' => 'Pr.',
            'Docteur'    => 'Dr.',
            default      => 'M.',
        };

        return "{$prefixe} " . strtoupper($this->nom) . ' ' . ucfirst($this->prenom);
    }

    // URL photo ou avatar généré automatiquement.
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && $this->photo !== 'default.jpg') {
            return asset('storage/photos/' . $this->photo);
        }
        return asset('images/default-avatar.png');
    }


    // Initiale du prénom pour avatar textuel.
    public function getInitialeAttribute(): string
    {
        return strtoupper(substr($this->prenom, 0, 1));
    }

}