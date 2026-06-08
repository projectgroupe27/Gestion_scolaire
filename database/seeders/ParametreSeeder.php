<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParametreSeeder extends Seeder
{
    public function run(): void
    {
        $parametres = [
            // ── Général ──
            [
                'cle'    => 'nom_etablissement',
                'valeur' => 'Mon Établissement',
                'groupe' => 'general',
                'label'  => 'Nom de l\'établissement',
            ],
            [
                'cle'    => 'adresse_etablissement',
                'valeur' => '',
                'groupe' => 'general',
                'label'  => 'Adresse',
            ],
            [
                'cle'    => 'telephone_etablissement',
                'valeur' => '',
                'groupe' => 'general',
                'label'  => 'Téléphone',
            ],
            [
                'cle'    => 'email_etablissement',
                'valeur' => '',
                'groupe' => 'general',
                'label'  => 'Email',
            ],
            [
                'cle'    => 'logo_etablissement',
                'valeur' => '',
                'groupe' => 'general',
                'label'  => 'Logo',
            ],

            // ── Académique ──
            [
                'cle'    => 'annee_academique',
                'valeur' => date('Y') . '-' . (date('Y') + 1),
                'groupe' => 'academique',
                'label'  => 'Année académique en cours',
            ],
            [
                'cle'    => 'session_active',
                'valeur' => 'normale',
                'groupe' => 'academique',
                'label'  => 'Session active',
            ],

            // ── Contestation ──
            [
                'cle'    => 'delai_contestation',
                'valeur' => '7',
                'groupe' => 'contestation',
                'label'  => 'Délai de contestation (jours)',
            ],
            [
                'cle'    => 'contestation_active',
                'valeur' => '1',
                'groupe' => 'contestation',
                'label'  => 'Autoriser les contestations',
            ],
        ];

        foreach ($parametres as $p) {
            DB::table('parametres')->updateOrInsert(
                ['cle' => $p['cle']],
                array_merge($p, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}