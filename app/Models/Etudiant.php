<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Contestation;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Etudiant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'matricule',
        'prenom',
        'nom',
        'email',
        'date_naissance',
        'sexe',
        'lieu_naissance',
        'nationalite',
        'telephone',
        'residence_actuelle',
        'photo',
        'acte_naissance',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'nationalite'  => 'string',
        'residence_actuelle' => 'string',
    ];

    // 
    // RELATIONS
    // 

    public function notesNormales(): HasMany
    {
        return $this->hasMany(Note::class)->where('session', 'normale');
    }

    public function contestations()
    {
        return $this->hasMany(Contestation::class);
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    /**
      * @deprecated  Utiliser inscriptions() à la place.
     */
    public function inscription(): HasMany
    {
        return $this->inscriptions();
    }

    /**
     * L'inscription active la plus récente.
     */
    public function inscriptionActive(): HasOne
    {
        return $this->hasOne(Inscription::class)
                    ->where('statut', 'valide')
                    ->latestOfMany();
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    
    /**
     * Les filières via hasManyThrough (inscription comme table pivot).
     */
    public function filieres()
    {
        return $this->hasManyThrough(
            Filiere::class,
            Inscription::class,
            'etudiant_id',  // FK inscriptions → etudiants
            'id',           // PK filieres
            'id',           // PK etudiants
            'filiere_id'    // FK inscriptions → filieres
        );
    }

    // 
    // ACCESSEURS
    // 

    public function getNomAttribute(): string
    {
        return strtoupper($this->attributes['nom']);
    }

    public function getPrenomAttribute(): string
    {
        return ucfirst(strtolower($this->attributes['prenom']));
    }

    public function getAgeAttribute(): ?int
    {
        if (!$this->date_naissance) return null;
        return $this->date_naissance->age;
    }

    //
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && $this->photo !== 'default.jpg') {
            return asset('storage/photos/' . $this->photo);
        }
        return asset('images/default-avatar.png');
    }


    // SCOPES


    
    public function scopeDeFiliere(Builder $query, int $filiereId): Builder
    {
        return $query->whereHas('inscriptions', function ($q) use ($filiereId) {
            $q->where('filiere_id', $filiereId);
        });
    }

    public function scopeActifs(Builder $query): Builder
    {
        return $query->whereHas('inscriptions', fn($q) => $q->where('statut', 'valide'));
    }


    // MÉTHODES STATIQUES


    public static function genererMatricule(): string
    {
        $annee = date('y');
        do {
            $numero    = rand(100, 9999);
            $matricule = 'ETU' . $numero . $annee;
            $existe    = self::where('matricule', $matricule)->exists();
        } while ($existe); // garantit l'unicité

        return $matricule;
    }

    // 
    // HOOKS
    // 

    protected static function booted(): void
    {
        static::creating(function (Etudiant $etudiant) {
            // Ne génère le matricule que s'il n'est pas déjà défini
            if (empty($etudiant->matricule)) {
                $etudiant->matricule = self::genererMatricule();
            }
        });
    }
}