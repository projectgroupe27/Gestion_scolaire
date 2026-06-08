<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Filiere extends Model
{
    protected $fillable = [
        'nom',
        'code',
        'niveau',
        'nbre_credits',
        'type',
        'entite_id',
        'departement_id',
    ];

    protected $casts = [
        'nom'    => 'string',
        'code'   => 'string',
        'niveau' => 'string',
        'type'   => 'string',
        'nbre_credits' => 'integer',
    ];
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    public function etudiants()
    {
        return $this->hasManyThrough(
            Etudiant::class,    // Modèle final
            Inscription::class, // Modèle intermédiaire
            'filiere_id',       // Clé sur inscriptions
            'id',               // Clé sur etudiants
            'id',               // Clé sur filieres
            'etudiant_id'       // Clé etudiant sur inscriptions
        );
    }
    // ── RELATIONS
    // La filière appartient à un département 
    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    // Une filière contient plusieurs matières 
    public function matieres(): HasMany
    {
        return $this->hasMany(Matiere::class);
    }

    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class);
    }
}
