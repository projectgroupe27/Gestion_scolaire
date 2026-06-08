<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    protected $fillable = ['cle', 'valeur', 'groupe', 'label'];

    // ── Récupérer une valeur par clé ──
    public static function get(string $cle, mixed $defaut = null): mixed
    {
        $p = self::where('cle', $cle)->first();
        return $p ? $p->valeur : $defaut;
    }

    // ── Définir (créer ou mettre à jour) une valeur par clé ──
    public static function set(string $cle, mixed $valeur, string $groupe = 'general'): void
    {
        self::updateOrCreate(
            ['cle'    => $cle],
            ['valeur' => $valeur, 'groupe' => $groupe]
        );
    }

    // ── Récupérer tous les paramètres d'un groupe sous forme clé => valeur ──
    public static function groupe(string $groupe): array
    {
        return self::where('groupe', $groupe)
            ->pluck('valeur', 'cle')
            ->toArray();
    }

    // ── Helpers métier ──
    public static function anneeAcademique(): string
    {
        return self::get('annee_academique', date('Y') . '-' . (date('Y') + 1));
    }

    public static function delaiContestation(): int
    {
        return (int) self::get('delai_contestation', 7);
    }

    public static function contestationActive(): bool
    {
        return (bool) self::get('contestation_active', true);
    }

    public static function nomEtablissement(): string
    {
        return self::get('nom_etablissement', 'Établissement');
    }
}