<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $fillable = [
        'etudiant_id',
        'filiere_id',
        'personnel_id',
        'statut',
        'entite_id',
        'niveau',
        'annee_academique',
        'date_inscription',
        'attestation_telechargee',
    ];


    protected function casts(): array
    {
        return [
            'date_inscription' => 'date',
            'entite_id' => 'string',
            'niveau' => 'string',
        ];
    }

    // RELATIONS


    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id');
    }

    public function entite()
    {
        return $this->belongsTo(Entite::class, 'entite_id');
    }
    // ACCESSEURS UTILES

    public function getValideeAttribute(): bool
    {
        return $this->statut === 'valide';
    }

    public function getRejeteeAttribute(): bool
    {
        return $this->statut === 'rejete';
    }
}
