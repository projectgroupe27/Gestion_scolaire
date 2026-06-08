<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matiere extends Model
{
    use HasFactory;

    protected $fillable = [
        'filiere_id',
        'enseignant_id',
        'semestre_id',
        'nom',
        'code',
        'credit',
    ];

    protected $casts = [
        'credit' => 'integer',
    ];

    // RELATIONS

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class);
    }

    // Enseignant principal (colonne directe)
    public function enseignant(): BelongsTo
    {
        return $this->belongsTo(Enseignant::class, 'enseignant_id');
    }

    // Tous les enseignants via la table pivot
    public function enseignants(): BelongsToMany  
    {
        return $this->belongsToMany(        
                    Enseignant::class,
                    'matiere_enseignant',
                    'matiere_id',
                    'enseignant_id'
                )
                ->withPivot(['role', 'annee_academique', 'peut_saisir_notes']);
    }

    // Enseignants de rang Docteur ou Professeur
    public function enseignantPrincipaux(): BelongsToMany
    {
        return $this->enseignants()             
                    ->wherePivotIn('role', ['Docteur', 'Professeur']); 
    }

    // Assistants
    public function assistantEnseignants(): BelongsToMany
    {
        return $this->enseignants()->wherePivot('role', 'Assistant');
    }

    // Notes associées à la matière
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class); 
    }

    // SCOPES

    public function scopeDeEnseignant($query, int $enseignantId)
    {
        return $query->where(function ($q) use ($enseignantId) {
            $q->where('enseignant_id', $enseignantId)
              ->orWhereHas('enseignants', fn($r) => $r->where('users.id', $enseignantId)); // ← était 'user.id'
        });
    }

    // MÉTHODES

    //vérifier si la matière a un enseignant assigné
    public function peutSaisirNotes(): bool
    {
        return $this->enseignant_id !== null;
    }
}