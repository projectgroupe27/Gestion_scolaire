<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Semestre;
use App\Models\Filiere;

class SemestreSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Semestre::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $filieres = Filiere::pluck('id', 'nom');

        $MIA  = $filieres->get('Mathématiques Informatiques et Applications (MIA)');
        $PC   = $filieres->get('Physique Chimie (PC)');
        $MPA  = $filieres->get('Mathématiques Pures et Applications (MPA)');
        $CAPT = $filieres->get('Chimie Analytique, Physique et Théorique (CAPT)');
        $BIO  = $filieres->get('Licence Biologie');
        $BVA  = $filieres->get('Biologie Végétale Appliquée (BVA)');

        $semestres = [

            // ── MIA (Licence — 6 semestres) ──
            ['filiere_id' => $MIA, 'code' => 'MIA-L1S1', 'nom' => 'Semestre 1'],
            ['filiere_id' => $MIA, 'code' => 'MIA-L1S2', 'nom' => 'Semestre 2'],
            ['filiere_id' => $MIA, 'code' => 'MIA-L2S3', 'nom' => 'Semestre 3'],
            ['filiere_id' => $MIA, 'code' => 'MIA-L2S4', 'nom' => 'Semestre 4'],
            ['filiere_id' => $MIA, 'code' => 'MIA-L3S5', 'nom' => 'Semestre 5'],
            ['filiere_id' => $MIA, 'code' => 'MIA-L3S6', 'nom' => 'Semestre 6'],

            // ── PC (Licence — 6 semestres) ──
            ['filiere_id' => $PC, 'code' => 'PC-L1S1', 'nom' => 'Semestre 1'],
            ['filiere_id' => $PC, 'code' => 'PC-L1S2', 'nom' => 'Semestre 2'],
            ['filiere_id' => $PC, 'code' => 'PC-L2S3', 'nom' => 'Semestre 3'],
            ['filiere_id' => $PC, 'code' => 'PC-L2S4', 'nom' => 'Semestre 4'],
            ['filiere_id' => $PC, 'code' => 'PC-L3S5', 'nom' => 'Semestre 5'],
            ['filiere_id' => $PC, 'code' => 'PC-L3S6', 'nom' => 'Semestre 6'],

            // ── MPA (Master — 4 semestres) ──
            ['filiere_id' => $MPA, 'code' => 'MPA-M1S1', 'nom' => 'Semestre 1'],
            ['filiere_id' => $MPA, 'code' => 'MPA-M1S2', 'nom' => 'Semestre 2'],
            ['filiere_id' => $MPA, 'code' => 'MPA-M2S3', 'nom' => 'Semestre 3'],
            ['filiere_id' => $MPA, 'code' => 'MPA-M2S4', 'nom' => 'Semestre 4'],

            // ── CAPT (Master — 4 semestres) ──
            ['filiere_id' => $CAPT, 'code' => 'CAPT-M1S1', 'nom' => 'Semestre 1'],
            ['filiere_id' => $CAPT, 'code' => 'CAPT-M1S2', 'nom' => 'Semestre 2'],
            ['filiere_id' => $CAPT, 'code' => 'CAPT-M2S3', 'nom' => 'Semestre 3'],
            ['filiere_id' => $CAPT, 'code' => 'CAPT-M2S4', 'nom' => 'Semestre 4'],

            // ── Licence Biologie (Licence — 6 semestres) ──
            ['filiere_id' => $BIO, 'code' => 'BIO-L1S1', 'nom' => 'Semestre 1'],
            ['filiere_id' => $BIO, 'code' => 'BIO-L1S2', 'nom' => 'Semestre 2'],
            ['filiere_id' => $BIO, 'code' => 'BIO-L2S3', 'nom' => 'Semestre 3'],
            ['filiere_id' => $BIO, 'code' => 'BIO-L2S4', 'nom' => 'Semestre 4'],
            ['filiere_id' => $BIO, 'code' => 'BIO-L3S5', 'nom' => 'Semestre 5'],
            ['filiere_id' => $BIO, 'code' => 'BIO-L3S6', 'nom' => 'Semestre 6'],

            // ── BVA (Master — 4 semestres) ──
            ['filiere_id' => $BVA, 'code' => 'BVA-M1S1', 'nom' => 'Semestre 1'],
            ['filiere_id' => $BVA, 'code' => 'BVA-M1S2', 'nom' => 'Semestre 2'],
            ['filiere_id' => $BVA, 'code' => 'BVA-M2S3', 'nom' => 'Semestre 3'],
            ['filiere_id' => $BVA, 'code' => 'BVA-M2S4', 'nom' => 'Semestre 4'],
        ];

        Semestre::insert($semestres);
    }
}