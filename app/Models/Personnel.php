<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Personnel extends Model
{
    use HasFactory;


    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'sexe',
        'telephone',
        'poste',
        'service',
        'user_id',
        'photo',
    ];


    protected $casts = [
        'sexe' => 'string',
        'poste' => 'string',
        'service' => 'string',
    ];

    //  RELATIONS 

    // Un personnel appartient à un compte utilisateur.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un personnel (secrétaire) gère plusieurs inscriptions.
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'personnel_id');
    }

    // Un personnel saisit plusieurs notes.
    public function notes()
    {
        return $this->hasMany(Note::class, 'saisi_par');
    }

    // Un personnel  a plusieurs étudiants.

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class, 'personnel_id');
    }


    // Un personnel  a plusieurs enseignants.
    public function enseignants()
    {
        return $this->hasMany(Enseignant::class, 'personnel_id');
    }


    // SCOPES (filtres réutilisables) ─
    // Filtrer par service.
    public function scopeDuService(Builder $query, string $service): Builder
    {
        return $query->where('service', $service);
    }

    // Filtrer par poste.
    public function scopeDuPoste(Builder $query, string $poste): Builder
    {
        return $query->where('poste', $poste);
    }


    // recuperer le poste
    public function getPosteAttribute($value)
    {
        return $value;
    }

    // recuperer le service
    public function getServiceAttribute($value)
    {
        return $value;
    }
    // Personnel ayant un compte utilisateur actif.
    public function scopeAvecCompte(Builder $query): Builder
    {
        return $query->whereNotNull('user_id');
    }

    //Recherche full-text sur nom, prénom, email.
    public function scopeRecherche(Builder $query, string $terme): Builder
    {
        return $query->where(function ($q) use ($terme) {
            $q->where('nom',    'like', "%{$terme}%")
                ->orWhere('prenom', 'like', "%{$terme}%")
                ->orWhere('email',  'like', "%{$terme}%");
        });
    }

    //  ACCESSORS (attributs calculés)
    // Nom complet : "MENSAH Koffi"

    public function getNomCompletAttribute(): string
    {
        return strtoupper($this->nom) . ' ' . ucfirst($this->prenom);
    }

    // URL de la photo ou avatar par défaut.
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && $this->photo !== 'default.jpg') {
            return asset('storage/photos/' . $this->photo);
        }
        return asset('images/default-avatar.png');
    }

    // Initiale pour avatar textuel.
    public function getInitialeAttribute(): string
    {
        return strtoupper(substr($this->prenom, 0, 1));
    }
}
