<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Entite;

class EntiteSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Entite::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $entites = [
            [
                'nom'         => 'Faculté des Sciences et Techniques',
                'sigle'       => 'FAST',
                'code'        => 'FAST-UAC',
                'description' => 'Faculté des Sciences et Techniques de l\'Université d\'Abomey-Calavi',
            ],
            [
                'nom'         => 'Faculté des Sciences Agronomiques',
                'sigle'       => 'FSA',
                'code'        => 'FSA-UAC',
                'description' => 'Faculté des Sciences Agronomiques de l\'Université d\'Abomey-Calavi',
            ],
            [
                'nom'         => 'École Polytechnique d\'Abomey-Calavi',
                'sigle'       => 'EPAC',
                'code'        => 'EPAC-UAC',
                'description' => 'École Polytechnique d\'Abomey-Calavi',
            ],
        ];

        Entite::insert($entites);
    }
}