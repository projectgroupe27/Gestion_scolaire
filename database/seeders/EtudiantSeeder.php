<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtudiantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   

        DB::statement ('SET FOREIGN_KEY_CHECKS=0') ; // Desactiver les FK
        \App\Models\Etudiant::truncate (); // Vider la table
        DB::statement('SET FOREIGN_KEY_CHECKS=1') ; // Reactiver les FK
        \App\Models\Etudiant::factory(50)->create();
        $this->command->info('Etudiants inserés : ' . count(\App\Models\Etudiant::all()));
    }
}