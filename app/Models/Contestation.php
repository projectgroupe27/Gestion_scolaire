<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contestation extends Model
{
    protected $fillable = [
        'note_id',
        'etudiant_id',
        'motif',
        'statut',
        'commentaire_admin',
        'traite_par',
        'traite_le',
        'transmis_le',
        'commentaire_enseignant',
        'nouvelle_note',
        'revise_le',
    ];

    protected $casts = [
        'traite_le'   => 'datetime',
        'transmis_le' => 'datetime',
        'revise_le'   => 'datetime',
        'nouvelle_note' => 'decimal:2',
    ];

    // ── Relations ──

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function traitePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traite_par');
    }

    // ── Helpers ──

    /**
     * L'étudiant est-il encore dans le délai de contestation ? (7 jours après saisie)
     */
    public static function dansDelai(Note $note): bool
    {
        $delai = \App\Models\Parametre::delaiContestation();
        return now()->diffInDays($note->created_at) <= $delai;
    }

    /**
     * Cette note a-t-elle déjà une contestation ?
     */
    public static function dejaContestee(int $noteId): bool
    {
        return self::where('note_id', $noteId)->exists();
    }

    // ── Scopes ──

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeTransmises($query)
    {
        return $query->where('statut', 'transmise');
    }

    public function scopeTraitees($query)
    {
        return $query->whereIn('statut', ['acceptee', 'rejetee']);
    }

    // ── Accesseurs statut ──

    public function estEnAttente(): bool
    {
        return $this->statut === 'en_attente';
    }

    public function estTransmise(): bool
    {
        return $this->statut === 'transmise';
    }

    public function estAcceptee(): bool
    {
        return $this->statut === 'acceptee';
    }

    public function estRejetee(): bool
    {
        return $this->statut === 'rejetee';
    }

    /**
     * Libellé lisible du statut
     */
    public function libelleStatut(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'transmise'  => 'Transmise à l\'enseignant',
            'acceptee'   => 'Acceptée',
            'rejetee'    => 'Rejetée',
            default      => '—',
        };
    }

    /**
     * Couleur CSS du statut
     */
    public function couleurStatut(): string
    {
        return match($this->statut) {
            'en_attente' => 'status-attente',
            'transmise'  => 'status-transmise',
            'acceptee'   => 'status-valide',
            'rejetee'    => 'status-rejete',
            default      => '',
        };
    }
}