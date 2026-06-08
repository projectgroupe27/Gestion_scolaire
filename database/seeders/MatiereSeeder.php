<?php

namespace Database\Seeders;

use App\Models\Matiere;
use Illuminate\Database\Seeder;
use App\Models\Semestre;
use App\Models\Filiere;
use App\Models\Enseignant;
use Illuminate\Support\Facades\DB;

class MatiereSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Matiere::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Semestres indexés par code
        $semestres   = Semestre::pluck('id', 'code');
        $filieres    = Filiere::pluck('id', 'nom');
        $enseignants = Enseignant::pluck('id', 'prenom');

        // ── Alias filières ──
        $MIA  = $filieres['Mathématiques Informatiques et Applications (MIA)'];
        $PC   = $filieres['Physique Chimie (PC)'];
        $MPA  = $filieres['Mathématiques Pures et Applications (MPA)'];
        $CAPT = $filieres['Chimie Analytique, Physique et Théorique (CAPT)'];
        $BIO  = $filieres['Licence Biologie'];
        $BVA  = $filieres['Biologie Végétale Appliquée (BVA)'];

        // ── Alias enseignants ──
        $JP       = $enseignants['Jean-Pierre'];
        $Marie    = $enseignants['Marie'];
        $Paul     = $enseignants['Paul'];
        $Clarisse = $enseignants['Clarisse'];
        $Didier   = $enseignants['Didier'];
        $Sophie   = $enseignants['Sophie'];
        $Fernand  = $enseignants['Fernand'];
        $Agathe   = $enseignants['Agathe'];
        $Romuald  = $enseignants['Romuald'];
        $Beatrice = $enseignants['Béatrice'];


        $matieres = [

            //  FILIÈRE MIA — Licence (6 semestres)
            // S1
            ['code' => 'INF101',  'nom' => 'Introduction à l\'informatique',    'credit' => 4, 'semestre_id' => $semestres['MIA-L1S1'], 'filiere_id' => $MIA, 'enseignant_id' => $Romuald],
            ['code' => 'MATH313', 'nom' => 'Logique et théorie des ensembles',  'credit' => 3, 'semestre_id' => $semestres['MIA-L1S1'], 'filiere_id' => $MIA, 'enseignant_id' => $JP],
            // S2
            ['code' => 'MATH201', 'nom' => 'Calcul différentiel et intégral',   'credit' => 6, 'semestre_id' => $semestres['MIA-L1S2'], 'filiere_id' => $MIA, 'enseignant_id' => $Marie],
            ['code' => 'INF201',  'nom' => 'Algorithmique de base',             'credit' => 4, 'semestre_id' => $semestres['MIA-L1S2'], 'filiere_id' => $MIA, 'enseignant_id' => $Romuald],
            // S3
            ['code' => 'INF301',  'nom' => 'Langage C',                         'credit' => 5, 'semestre_id' => $semestres['MIA-L2S3'], 'filiere_id' => $MIA, 'enseignant_id' => $Agathe],
            ['code' => 'MATH302', 'nom' => 'Algèbre générale',                  'credit' => 4, 'semestre_id' => $semestres['MIA-L2S3'], 'filiere_id' => $MIA, 'enseignant_id' => $Clarisse],
            // S4
            ['code' => 'INF401',  'nom' => 'Développement web',                 'credit' => 4, 'semestre_id' => $semestres['MIA-L2S4'], 'filiere_id' => $MIA, 'enseignant_id' => $Romuald],
            ['code' => 'MATH403', 'nom' => 'Anglais scientifique',              'credit' => 2, 'semestre_id' => $semestres['MIA-L2S4'], 'filiere_id' => $MIA, 'enseignant_id' => $Marie],
            // S5
            ['code' => 'MATH502', 'nom' => 'Théorie des graphes',               'credit' => 3, 'semestre_id' => $semestres['MIA-L3S5'], 'filiere_id' => $MIA, 'enseignant_id' => $Beatrice],
            ['code' => 'MATH503', 'nom' => 'Géométrie des courbes et surfaces', 'credit' => 5, 'semestre_id' => $semestres['MIA-L3S5'], 'filiere_id' => $MIA, 'enseignant_id' => $Sophie],
            // S6
            ['code' => 'INF601',  'nom' => 'Algorithmique et structures de données', 'credit' => 4, 'semestre_id' => $semestres['MIA-L3S6'], 'filiere_id' => $MIA, 'enseignant_id' => $Agathe],
            ['code' => 'MATH603', 'nom' => 'Projet de fin de licence',          'credit' => 6, 'semestre_id' => $semestres['MIA-L3S6'], 'filiere_id' => $MIA, 'enseignant_id' => $JP],

            //  FILIÈRE PC — Licence (6 semestres)
            // S1
            ['code' => 'PHY101',  'nom' => 'Physique générale I',                'credit' => 5, 'semestre_id' => $semestres['PC-L1S1'], 'filiere_id' => $PC, 'enseignant_id' => $Didier],
            ['code' => 'CHI101',  'nom' => 'Chimie générale I',                  'credit' => 5, 'semestre_id' => $semestres['PC-L1S1'], 'filiere_id' => $PC, 'enseignant_id' => $Marie],
            // S2
            ['code' => 'PHY201',  'nom' => 'Électromagnétisme I',                'credit' => 5, 'semestre_id' => $semestres['PC-L1S2'], 'filiere_id' => $PC, 'enseignant_id' => $Fernand],
            ['code' => 'MATH3002', 'nom' => 'Algèbre linéaire II',                'credit' => 4, 'semestre_id' => $semestres['PC-L1S2'], 'filiere_id' => $PC, 'enseignant_id' => $Clarisse],
            // S3
            ['code' => 'PHY301',  'nom' => 'Mécanique du point',                 'credit' => 4, 'semestre_id' => $semestres['PC-L2S3'], 'filiere_id' => $PC, 'enseignant_id' => $Fernand],
            ['code' => 'PHY302',  'nom' => 'Thermodynamique',                    'credit' => 5, 'semestre_id' => $semestres['PC-L2S3'], 'filiere_id' => $PC, 'enseignant_id' => $Beatrice],
            // S4
            ['code' => 'CHI401',  'nom' => 'Chimie organique II',                'credit' => 5, 'semestre_id' => $semestres['PC-L2S4'], 'filiere_id' => $PC, 'enseignant_id' => $Fernand],
            ['code' => 'MATH2801', 'nom' => 'Probabilités et statistiques',       'credit' => 4, 'semestre_id' => $semestres['PC-L2S4'], 'filiere_id' => $PC, 'enseignant_id' => $Clarisse],
            // S5
            ['code' => 'PHY501',  'nom' => 'Mécanique quantique I',              'credit' => 5, 'semestre_id' => $semestres['PC-L3S5'], 'filiere_id' => $PC, 'enseignant_id' => $Fernand],
            ['code' => 'PHY502',  'nom' => 'Physique nucléaire',                 'credit' => 4, 'semestre_id' => $semestres['PC-L3S5'], 'filiere_id' => $PC, 'enseignant_id' => $Beatrice],
            // S6
            ['code' => 'CHI601',  'nom' => 'Chimie théorique',                   'credit' => 5, 'semestre_id' => $semestres['PC-L3S6'], 'filiere_id' => $PC, 'enseignant_id' => $Marie],
            ['code' => 'MATH7101', 'nom' => 'Projet de fin de licence',           'credit' => 6, 'semestre_id' => $semestres['PC-L3S6'], 'filiere_id' => $PC, 'enseignant_id' => $Romuald],

            //  FILIÈRE MPA — Master (4 semestres)
            // S1
            ['code' => 'MATH902', 'nom' => 'Systèmes dynamiques',               'credit' => 5, 'semestre_id' => $semestres['MPA-M1S1'], 'filiere_id' => $MPA, 'enseignant_id' => $Didier],
            // S2
            ['code' => 'MATH1403', 'nom' => 'Théorie des modules',               'credit' => 5, 'semestre_id' => $semestres['MPA-M1S2'], 'filiere_id' => $MPA, 'enseignant_id' => $Clarisse],
            // S3
            ['code' => 'MATH1904', 'nom' => 'Optimisation',                      'credit' => 4, 'semestre_id' => $semestres['MPA-M2S3'], 'filiere_id' => $MPA, 'enseignant_id' => $Paul],
            // S4
            ['code' => 'MATH2304', 'nom' => 'Stage en laboratoire',              'credit' => 10,'semestre_id' => $semestres['MPA-M2S4'], 'filiere_id' => $MPA, 'enseignant_id' => $Beatrice],

            //  FILIÈRE CAPT — Master (4 semestres)
            // S1
            ['code' => 'CHI1101', 'nom' => 'Chimie analytique avancée',         'credit' => 6, 'semestre_id' => $semestres['CAPT-M1S1'], 'filiere_id' => $CAPT, 'enseignant_id' => $Sophie],
             // S2
            ['code' => 'CHI204', 'nom' => 'Méthodes séparatives',              'credit' => 4, 'semestre_id' => $semestres['CAPT-M1S2'], 'filiere_id' => $CAPT, 'enseignant_id' => $Marie],
            // S3
            ['code' => 'CHI304', 'nom' => 'Chimie environnementale',           'credit' => 4, 'semestre_id' => $semestres['CAPT-M2S3'], 'filiere_id' => $CAPT, 'enseignant_id' => $Paul],
            // S4
            ['code' => 'CHI404', 'nom' => 'Stage en laboratoire',              'credit' => 10,'semestre_id' => $semestres['CAPT-M2S4'], 'filiere_id' => $CAPT, 'enseignant_id' => $Agathe],

            //  FILIÈRE Licence Biologie (6 semestres)
            // S1
            ['code' => 'MATH2501','nom' => 'Mathématiques pour biologistes',     'credit' => 3, 'semestre_id' => $semestres['BIO-L1S1'], 'filiere_id' => $BIO, 'enseignant_id' => $Didier],
            // S2
            ['code' => 'BIO203', 'nom' => 'Écologie générale',                  'credit' => 4, 'semestre_id' => $semestres['BIO-L1S2'], 'filiere_id' => $BIO, 'enseignant_id' => $Sophie],
            // S3
            ['code' => 'BIO304', 'nom' => 'Biologie moléculaire I',             'credit' => 4, 'semestre_id' => $semestres['BIO-L2S3'], 'filiere_id' => $BIO, 'enseignant_id' => $Sophie],
            // S4
            ['code' => 'BIO404', 'nom' => 'Parasitologie',                      'credit' => 4, 'semestre_id' => $semestres['BIO-L2S4'], 'filiere_id' => $BIO, 'enseignant_id' => $Paul],
            // S5
            ['code' => 'BIO504', 'nom' => 'Bioinformatique',                    'credit' => 4, 'semestre_id' => $semestres['BIO-L3S5'], 'filiere_id' => $BIO, 'enseignant_id' => $Didier],
            // S6
            ['code' => 'BIO604', 'nom' => 'Projet de fin de licence',           'credit' => 6, 'semestre_id' => $semestres['BIO-L3S6'], 'filiere_id' => $BIO, 'enseignant_id' => $JP],

            //  FILIÈRE BVA — Master (4 semestres)
            // S1
            ['code' => 'ANG1801', 'nom' => 'Anglais scientifique',               'credit' => 2, 'semestre_id' => $semestres['BVA-M1S1'], 'filiere_id' => $BVA, 'enseignant_id' => $JP],
            // S2
            ['code' => 'BIO2704', 'nom' => 'Agroforesterie',                     'credit' => 4, 'semestre_id' => $semestres['BVA-M1S2'], 'filiere_id' => $BVA, 'enseignant_id' => $Sophie],
            // S3
            ['code' => 'BIO3904', 'nom' => 'Gestion des ressources naturelles',  'credit' => 4, 'semestre_id' => $semestres['BVA-M2S3'], 'filiere_id' => $BVA, 'enseignant_id' => $JP],
            // S4
            ['code' => 'BIO4404', 'nom' => 'Stage de terrain',                   'credit' => 10,'semestre_id' => $semestres['BVA-M2S4'], 'filiere_id' => $BVA, 'enseignant_id' => $Paul],
        ];

        Matiere::insert($matieres);
    }
}