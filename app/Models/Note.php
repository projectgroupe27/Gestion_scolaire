<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Contestation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use \Illuminate\Database\Eloquent\Relations\HasOne;

class Note extends Model
{
    protected $fillable = [
        'etudiant_id',
        'matiere_id',
        'semestre_id',
        'session',
        'note',
        'appreciation',
        'saisi_par',
        'validee',
        'contestee',
        'annee_academique',
        'motif_contest',
        'contestee_le',
    ];

    protected $casts = [
        'note'         => 'float',
        'contestee_le' => 'datetime',
        'validee'      => 'datetime',
    ];

    public $timestamps = true;
    // RELATIONS


    // Dans Note.php
    public function contestation() 
    {
        return $this->hasOne(Contestation::class);
    }
    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class);
    }

    // La note a été saisie par un personnel
    public function saisiPar(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'saisi_par');
    }

    // HOOKS

    protected static function boot(): void
    {
        parent::boot();

        // Calculer automatiquement l'appréciation avant chaque sauvegarde
        static::saving(function (Note $note) {
            $valeur = $note->attributes['note'] ?? null;
            $note->appreciation = self::calculerAppreciation($valeur);
        });
    }

    // ACCESSEURS

    /**
     * Vérifie si la note est validée
     * Usage : $note->est_validee
     */
    public function getEstValideeAttribute(): bool
    {
        return !empty($this->validee);
    }

    
    // MÉTHODES STATIQUES

    /**
     * Calcule l'appréciation textuelle selon la note /20
     */
    public static function calculerAppreciation(?float $note): string
    {
        if ($note === null) {
            return 'Non noté';
        }

        return match (true) {
            $note >= 18 => 'Excellent',
            $note >= 16 => 'Très Bien',
            $note >= 14 => 'Bien',
            $note >= 12 => 'Assez Bien',
            $note >= 10 => 'Passable',
            $note >= 8  => 'Insuffisant',
            default     => 'Insuffisant',
        };
    }

    /**
     * Calcule la moyenne pondérée d'un étudiant pour une année.
     * @param string $session 'normale' | 'rattrapage' | 'toutes'
     */
    public static function calculerMoyenne(
        int    $etudiantId,
        string $anneeAcademique,
        string $session = 'toutes'
    ): ?float {
        $notes = self::where('etudiant_id', $etudiantId)
            ->where('annee_academique', $anneeAcademique)
            ->with('matiere')
            ->get();

        if ($notes->isEmpty()) {
            return null;
        }

        // ── Construire les notes finales par matière ──
        // Règle : rattrapage remplace normale SEULEMENT si normale < 10
        $notesFinales = [];

        foreach ($notes as $note) {
            $matiereId = $note->matiere_id;

            if ($note->session === 'rattrapage') {
                $noteNormale = $notesFinales[$matiereId] ?? null;

                // Remplacer par rattrapage seulement si ajourné en normale
                if ($noteNormale && ($noteNormale->attributes['note'] ?? 0) < 10) {
                    $notesFinales[$matiereId] = $note;
                }
                // Si admis en normale → rattrapage ignoré pour la moyenne
            } elseif (!isset($notesFinales[$matiereId])) {
                $notesFinales[$matiereId] = $note;
            }
        }

        if (empty($notesFinales)) {
            return null;
        }

        // ── Calculer la moyenne pondérée par crédit ──
        $sommeNotesCoeff = 0;
        $sommeCoeff      = 0;

        foreach ($notesFinales as $note) {
            $coeff = $note->matiere?->credit ?? 1;

            $noteVal = $note->attributes['note'] ?? 0;

            $sommeNotesCoeff += $noteVal * $coeff;
            $sommeCoeff      += $coeff;
        }

        return $sommeCoeff === 0 ? null : round($sommeNotesCoeff / $sommeCoeff, 2);
    }

    // MÉTHODES D'INSTANCE

    /**
     * Vérifie si la note est une réussite (>= 10)
     */
    public function isReussie(): bool
    {
        return ($this->note ?? 0) >= 10;
    }
}