<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Departement;
use App\Models\Entite;
use App\Models\Filiere;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Filiere::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $departements = Departement::pluck('id', 'nom');
        $entites      = Entite::pluck('id', 'sigle');

        $FAST = $entites['FAST'];
        $FSA  = $entites['FSA'];
        $EPAC = $entites['EPAC'];

        $filieres = [

            //  FAST 
            [
                'nom'            => 'Mathématiques Informatiques et Applications (MIA)',
                'nbre_credits'   => '180',
                'niveau'         => 'Licence',
                'type'           => 'licence',
                'duree_annees'   => 3,
                'departement_id' => $departements['Mathématique'],
                'entite_id'      => $FAST,
            ],
            [
                'nom'            => 'Physique Chimie (PC)',
                'nbre_credits'   => '180',
                'type'           => 'licence',
                'niveau'         => 'Licence',
                'duree_annees'   => 3,
                'departement_id' => $departements['Physique Chimie'],
                'entite_id'      => $FAST,
            ],
            [
                'nom'            => 'Mathématiques Pures et Applications (MPA)',
                'nbre_credits'   => '180',
                'type'           => 'master',
                'niveau'         => 'Master',
                'duree_annees'   => 2,
                'departement_id' => $departements['Mathématique'],
                'entite_id'      => $FAST,
            ],
            [
                'nom'            => 'Chimie Analytique, Physique et Théorique (CAPT)',
                'nbre_credits'   => '180',
                'type'           => 'master',
                'niveau'         => 'Master',
                'duree_annees'   => 2,
                'departement_id' => $departements['Physique Chimie'],
                'entite_id'      => $FAST,
            ],

            // ── FSA ───────────────────────────────────────────────
            [
                'nom'            => 'Licence Biologie',
                'nbre_credits'   => '180',
                'type'           => 'licence',
                'niveau'         => 'Licence',
                'duree_annees'   => 3,
                'departement_id' => $departements['Biologie'],
                'entite_id'      => $FSA,
            ],
            [
                'nom'            => 'Biologie Végétale Appliquée (BVA)',
                'nbre_credits'   => '180',
                'type'           => 'master',
                'niveau'         => 'Master',
                'duree_annees'   => 2,
                'departement_id' => $departements['Biologie'],
                'entite_id'      => $FSA,
            ],
        ];

        Filiere::insert($filieres);
    }
}